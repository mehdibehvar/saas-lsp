<?php

namespace App\Modules\LMS\Product\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\General\Contracts\Exceptions\BusinessException;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Services\VideoStream\VideoStream;
use App\Core\Persona\Entities\Persona;
use App\Core\SuperType\Entities\SuperType;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\Positions;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductAccessType;
use App\Modules\LMS\Product\Enums\ProductAgeRange;
use App\Modules\LMS\Product\Enums\ProductCycleDays;
use App\Modules\LMS\Product\Enums\ProductEstimatedTime;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductStreamService;
use App\Modules\LMS\Product\Enums\ProductSupportType;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Modules\LMS\Product\Exceptions\Business\ProductApplicationException;
use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use App\Modules\LMS\Product\Jobs\ImportProductItem;
use App\Modules\LMS\Product\Jobs\UploadChapterItemsMainVideoToStreamServiceJob;
use App\Modules\LMS\Product\Services\ProductSearchService;
use App\Modules\LMS\Product\Services\ProductStatService;
use App\Modules\LMS\Product\Services\UploadMainVideosToStreamingService;
use App\Modules\LMS\Product\Validators\Product\DeleteProductValidator;
use App\Modules\LMS\Product\Validators\Product\SetColorValidator;
use App\Modules\LMS\Product\Validators\Product\UploadBannerValidator;
use App\Modules\LMS\Product\Validators\Product\UploadCatalogueValidator;
use App\Modules\LMS\Product\Validators\Product\UploadIntroVideoValidator;
use App\Modules\Support\Entities\Community;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function list(Request $request)
    {
        $productsFilter = new ProductsFilter();
        $products = $productsFilter
            ->withCount([
                'items as items_count_without_chapters_and_headings' => function ($query) {
                    $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading]);
                },
                'items as published_items_count_without_chapters_and_headings' => function ($query) {
                    $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                        ->whereNotNull('published_at');
                },
                'items as chapters_count' => function ($query) {
                    $query->where('type', ProductItemType::Chapter);
                },
                'items as published_chapters_count' => function ($query) {
                    $query->where('type', ProductItemType::Chapter)
                        ->whereNotNull('published_at');
                },
                'enrollments'
            ])
            ->applyRequestFilters($request)
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate($request->query->get('page_size') ?? 100);

        if ($request->ajax()) {
            return JsonResponse::json('', 200, [
                'products' => $products,
            ]);
        }

        return WebResponse::view('modules.lms.product.list', compact('products'));
    }

    public function search(Request $request)
    {
        $productSearchService = new ProductSearchService($request);

        return JsonResponse::success('', $productSearchService->result());
    }

    public function plans(Request $request, Product $product)
    {
        return WebResponse::view('modules.lms.product.forms.payment-plans', compact('product'));
    }

    public function addOrEdit(Request $request, Product $product)
    {
        $productSuperTypeSetting = SuperType::lms() ?? [];
        $productTypes = ProductType::persianList();
        $accessTypes = ProductAccessType::persianList();
        $productStatuses = ProductStatus::persianList();
        $ageRange = ProductAgeRange::persianList();
        $supportType = ProductSupportType::persianList();
        $categories = Term::where('type', 'category')->where('module', 'lms')->latest()->get();
        $tags = Term::where('type', 'tag')->where('module', 'general')->latest()->get();
        $careerPositions = Position::all();
        $productStreamService = ProductStreamService::persianList();
        $productCycleDays = ProductCycleDays::persianList();
        $estimatedTime = ProductEstimatedTime::persianList();
        $isEdit = str_contains($request->getUri(), 'edit');
        $personas = Persona::all();
        $settingStreamService = config('services.video_streaming.provider');

        $product->load('terms');
        $productCategories = $product->terms->where('type', 'category')->pluck('id')->toArray();
        $productTags = $product->terms->where('type', 'tag')->pluck('id')->toArray();
        $interviewers = User::query()->whereJsonContains('permissions', 'marketing:read')->
        orWhereJsonContains('permissions', 'lms:read')->get();

        $teacherPosition = Positions::Teacher->value;
        $teachers = Employee::query()
            ->where(function ($query) use ($teacherPosition) {
                $query
                    ->where('position_id', $teacherPosition)
                    ->orWhereJsonContains('other_positions', "$teacherPosition");
            })
            ->get();

        $communites = Community::all();

        return WebResponse::view(
            'modules.lms.product.form-add-edit',
            compact('productTypes', 'accessTypes', 'productStatuses', 'ageRange',
                'supportType', 'product', 'productSuperTypeSetting', 'categories', 'tags',
                'careerPositions', 'productStreamService', 'productCycleDays', 'estimatedTime',
                'isEdit', 'productCategories', 'productTags', 'personas',
                'interviewers', 'teachers', 'communites', 'settingStreamService'
            )
        );
    }

    public function productItemsEditor(Request $request, $slug)
    {
        $product = Product::with('items')->whereSlug($slug)->first();
        if (!$product) {
            throw ProductApplicationException::couldNotFindProduct();
        }

        return WebResponse::view('modules.lms.product.product-editor', compact('product'));
    }

    public function remove(Request $request, Product $product)
    {
        try {
            $product->remove();
        } catch (Exception $exception) {
            return JsonResponse::forbidden($exception->getMessage());
        }

        return JsonResponse::success('محصول مورد نظر با موفقیت حذف شد');
    }

    public function uploadCatalogueAndBannerForm(Request $request, Product $product)
    {
        $deleteCode = Str::random(10);
        $channels = [];
        if (empty($product->stream_id) and !empty(config('services.video_streaming.api_key'))) {
            $videoStreamService = new VideoStream();
            $channels = $videoStreamService->getChannels(perPage: 500)['data'];
        }
        $meta = $product->meta;
        $seo = $product->seo;

        $productStatService = new ProductStatService($product);
        $uploadedVideosCountToStreamService = $productStatService->uploadedMainVideosToStreamServiceCount();
        $mainVideosCount = $productStatService->productItemsThatHaveMainVideoCount();

        return WebResponse::view(
            'modules.lms.product.form-upload-catalogue-banner',
            compact('seo', 'meta', 'product', 'deleteCode', 'channels', 'uploadedVideosCountToStreamService', 'mainVideosCount')
        );
    }

    public function uploadCatalogue(Request $request, Product $product)
    {
        $catalogueValidator = UploadCatalogueValidator::validateOrFail($request->all());

        try {
            if ($request->has('file')) {
                $catalogue = json_decode($catalogueValidator->get('file'), true);
                $attachmentCatalogue = Attachment::createOrUpdate($catalogue, $catalogueValidator->get('title'));
                $catalogueFullUrl = Storage::url($attachmentCatalogue->url);

                $product->catalogue_url = ['url' => $catalogueFullUrl, 'title' => $catalogueValidator->get('title')];
                $product->save();
            }

        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('آپلود شد');
    }

    public function uploadBanner(Request $request, Product $product)
    {
        $bannerValidator = UploadBannerValidator::validateOrFail($request->all());
        try {

            if ($request->has('file')) {
                $banner = json_decode($bannerValidator->get('file'), true);
                $attachmentBanner = Attachment::createOrUpdate($banner, $bannerValidator->get('title'));
                $bannerFullUrl = Storage::url($attachmentBanner->url);

                $product->banner_url = ['url' => $bannerFullUrl, 'title' => $bannerValidator->get('title')];
                $product->save();
            }

        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('آپلود شد');
    }

    public function uploadIntroVideo(Request $request, Product $product)
    {
        $bannerValidator = UploadIntroVideoValidator::validateOrFail($request->all());
        try {

            if ($request->has('file')) {
                $banner = json_decode($bannerValidator->get('file'), true);
                $attachmentBanner = Attachment::createOrUpdate($banner, $bannerValidator->get('title'));
                $bannerFullUrl = Storage::url($attachmentBanner->url);

                $product->intro_video = ['url' => $bannerFullUrl, 'title' => $bannerValidator->get('title')];
                $product->save();
            }

        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('آپلود شد');
    }

    public function setColor(Request $request, Product $product)
    {
        $setColorValidator = SetColorValidator::validateOrFail($request->all());

        try {
            if ($request->has('icon_single_color')) {
                $iconSingleColor = json_decode($setColorValidator->get('icon_single_color'), true);
                $attachmentIconSingleColor = Attachment::createOrUpdate($iconSingleColor);
                $iconSingleColorFullUrl = Storage::url($attachmentIconSingleColor->url);

                $product->icon_single_color = $iconSingleColorFullUrl;
                $product->save();
            }

            if ($request->has('icon_multi_color')) {
                $iconMultiColor = json_decode($setColorValidator->get('icon_multi_color'), true);
                $attachmentIconMultiColor = Attachment::createOrUpdate($iconMultiColor);
                $iconMultiColorFullUrl = Storage::url($attachmentIconMultiColor->url);

                $product->icon_multi_color = $iconMultiColorFullUrl;
                $product->save();
            }

            if ($request->has('color')) {
                $product->color = $setColorValidator->get('color');
                $product->save();
            }
        } catch (Exception $exception) {
            return JsonResponse::badRequest($exception->getMessage());
        }

        return JsonResponse::success('ذخیره شد');
    }

    public function delete(Request $request, Product $product)
    {
        $DeleteProductValidator = DeleteProductValidator::validateOrFail($request->all());
        $product->delete();
        return JsonResponse::success('محصول با موفقیت حذف شد', [
            'backUrl' => route('lms.product.list')
        ]);
    }

    public function importItems(Request $request, Product $product)
    {
        $videoStreamService = new VideoStream();
        $channelVideos = $videoStreamService->getVideos($request->get('channel_id'), perPage: 500)['data'];

        $parent = ProductItem::query()->firstOrCreate([
            'product_id' => $product->id,
            'type' => ProductItemType::Chapter,
            'title' => $product->title,
        ], [
            'order' => 0,
            'creator_id' => auth()->id(),
            'published_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $videosCount = sizeof($channelVideos);
        foreach ($channelVideos as $round => $video)
            ImportProductItem::dispatch($video, $product, $parent, auth()->id(), $videosCount - ++$round);

        $product->stream_id = $request->get('channel_id');
        $product->save();

        return JsonResponse::success(sprintf('%s جلسه با موفقیت ایمپورت شد!', $videosCount), [
            'backUrl' => route('lms.product.editor', $product->slug)
        ]);
    }

    public function metadata(Request $request, Product $product)
    {
        $meta = $product->meta;
        $seo = $product->seo;
        $meta['slogan'] = strip_tags($request->get('slogan'));
        $meta['short_description'] = $request->get('short_description');
        $meta['demo_video_urls'] = explode("\r\n", $request->get('demo_video_urls'));

        $seo['title'] = $request->get('seo_title');
        $seo['description'] = $request->get('seo_description');

        $product->meta = $meta;
        $product->seo = $seo;
        $product->description = $request->get('description');
        $product->save();

        return JsonResponse::success('اطلاعات با موفقیت ذخیره شد');
    }

    public function uploadToStreamService(Request $request, Product $product)
    {
        if ($request->get('confirm') != 'true') {
            return JsonResponse::unprocessableEntity('لطفا تیک اطمینان انتقال را بزنید');
        }

        try {
            $uploadMainVideosToStreamService = new UploadMainVideosToStreamingService($product);
            $uploadMainVideosToStreamService->upload();
        } catch (BusinessException $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        } catch (Exception $exception) {
            Log::error($exception->getMessage(), $exception->getTrace());
        }

        return JsonResponse::success(sprintf("در حال انتقال جلسات به سرویس %s", config('services.video_streaming.provider')));
    }
}
