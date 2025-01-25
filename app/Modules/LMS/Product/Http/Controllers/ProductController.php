<?php

declare(strict_types=1);

namespace App\Modules\LMS\Product\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Services\VideoStream\VideoStream;
use App\Core\Persona\Entities\Persona;
use App\Core\Platform\Entities\Setting;
use App\Core\SuperType\Entities\SuperType;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Exceptions\BusinessException;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\Positions;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductLandingType;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Modules\LMS\Product\Exceptions\Business\ProductApplicationException;
use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use App\Modules\LMS\Product\Http\Resources\AddAndEditProductFormResourceTransformer;
use App\Modules\LMS\Product\Jobs\ImportProductItem;
use App\Modules\LMS\Product\Jobs\ProductToStreamJob;
use App\Modules\LMS\Product\Repositories\ProductRepository;
use App\Modules\LMS\Product\Services\ProductQuickPayService;
use App\Modules\LMS\Product\Services\ProductSearchService;
use App\Modules\LMS\Product\Services\ProductStatService;
use App\Modules\LMS\Product\Validators\Product\DeleteProductValidator;
use App\Modules\LMS\Product\Validators\Product\QuickPayProductValidator;
use App\Modules\LMS\Product\Validators\Product\SetColorValidator;
use App\Modules\LMS\Product\Validators\Product\UploadBannerValidator;
use App\Modules\LMS\Product\Validators\Product\UploadCatalogueValidator;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\Support\Entities\Community;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct(
        private ProductRepository $productRepository
    ) {
    }

    public function list(Request $request)
    {
        if (! $request->filled('type')) {
            return redirect()->route('lms.product.list', [
                'type' => ProductType::Offline->value,
            ]);
        }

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
                'enrollments',
            ])
            ->with(['mainTeacherFaculty', 'media'])
            ->applyRequestFilters($request)
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate(40);

        $productTypeCounts = $this->productRepository
            ->select('type', DB::raw('count(*) as count'))
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        $menus = ProductType::listMenuHeader($productTypeCounts);

        foreach ($products as $product) {
            $product->main_teacher = $product->mainTeacherFaculty->first();
        }

        if ($request->ajax()) {
            return JsonResponse::json('', 200, [
                'products' => $products,
            ]);
        }

        $registerSetting = Setting::query()
            ->where('key', 'required_registration_fields')
            ->first();
        $gateways = Gateway::query()
            ->where('is_active', true)
            ->get(['id', 'name_fa', 'is_default']);

        return WebResponse::view(
            'modules.lms.product.list',
            compact('products', 'menus', 'registerSetting', 'gateways')
        );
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
        $categories = Term::where('type', 'category')->where('module', 'lms')->latest()->get();
        $tags = Term::where('type', 'tag')->where('module', 'general')->latest()->get();
        $careerPositions = Position::all();
        $personas = Persona::all();
        $product->load([
            'terms',
            'userFaculty' => fn ($query) => $query
                ->orderByPivot('share', 'desc')
                ->orderByPivot('is_main', 'desc'),
        ]);
        $productCategories = $product->terms->where('type', 'category')->pluck('id')->toArray();
        $productTags = $product->terms->where('type', 'tag')->pluck('id')->toArray();
        $interviewers = User::query()
            ->whereJsonContains('permissions', 'marketing:read')
            ->orWhereJsonContains('permissions', 'lms:read')
            ->get();

        $teacherPosition = Positions::Teacher->value;
        $teachers = Employee::query()
            ->where(function ($query) use ($teacherPosition) {
                $query
                    ->where('position_id', $teacherPosition)
                    ->orWhereJsonContains('other_positions', "{$teacherPosition}");
            })
            ->get();

        $communities = Community::all();

        $products = Product::all(['id', 'title']);

        $productTransformer = new AddAndEditProductFormResourceTransformer($request, $product);
        $productTransformer->setProductSuperTypeSetting($productSuperTypeSetting);
        $productTransformer->setCategories($categories);
        $productTransformer->setTags($tags);
        $productTransformer->setCareerPositions($careerPositions);
        $productTransformer->setPersonas($personas);
        $productTransformer->setProductCategories($productCategories);
        $productTransformer->setProductTags($productTags);
        $productTransformer->setInterviewers($interviewers);
        $productTransformer->setTeachers($teachers);
        $productTransformer->setCommunities($communities);
        $productTransformer->setProducts($products);
        $productTransformer->setLandingTypes(ProductLandingType::cases());

        $productTransformer = $productTransformer->transform();

        return WebResponse::view('modules.lms.product.form-add-edit', compact('productTransformer'));
    }

    public function productItemsEditor(Request $request, $slug)
    {
        $product = Product::with('items')->whereSlug($slug)->first();
        if (! $product) {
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
        $product->load(['media']);
        $deleteCode = Str::random(10);
        $channels = [];
        if (config('services.video_streaming.enable')) {
            $videoStreamService = new VideoStream();
            $channels = $videoStreamService->getChannels(perPage: 500)['data'];
        }
        $meta = $product->meta;
        $seo = $product->seo;

        $productStatService = new ProductStatService($product);
        $uploadedVideosCountToStreamService = $productStatService->uploadedMainVideosToStreamServiceCount();
        $mainVideosCount = $productStatService->productItemsThatHaveMainVideoCount();
        $quickPayLinks = ProductQuickPayService::implode($product->meta['quick_pay_link'] ?? []);

        return WebResponse::view(
            'modules.lms.product.form-upload-catalogue-banner-sidebar',
            compact(
                'seo',
                'meta',
                'product',
                'deleteCode',
                'channels',
                'uploadedVideosCountToStreamService',
                'mainVideosCount',
                'quickPayLinks'
            )
        );
    }

    public function uploadCatalogue(Request $request, Product $product)
    {
        $catalogueValidator = UploadCatalogueValidator::validateOrFail($request->all());

        try {
            //            if ($request->has('file')) {
            //                $catalogue = json_decode($catalogueValidator->get('file'), true);
            //                $attachmentCatalogue = Attachment::createOrUpdate($catalogue, $catalogueValidator->get('title'));
            //                $catalogueFullUrl = Storage::url($attachmentCatalogue->url);
            //
            //                $product->catalogue_url = ['url' => $catalogueFullUrl, 'title' => $catalogueValidator->get('title')];
            //                $product->save();
            //            }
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

                $product->banner_url = [
                    'url' => $bannerFullUrl,
                    'title' => $bannerValidator->get('title'),
                ];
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
            'backUrl' => route('lms.product.list'),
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
            'updated_at' => now(),
        ]);

        $videosCount = count($channelVideos);
        foreach ($channelVideos as $round => $video) {
            ImportProductItem::dispatch($video, $product, $parent, auth()->id(), $videosCount - ++$round);
        }

        $product->stream_id = $request->get('channel_id');
        $product->save();

        return JsonResponse::success(sprintf('%s جلسه با موفقیت ایمپورت شد!', $videosCount), [
            'backUrl' => route('lms.product.editor', $product->slug),
        ]);
    }

    public function metadata(Request $request, Product $product)
    {
        $meta = $product->meta;
        $seo = $product->seo;
        $meta['slogan'] = strip_tags($request->get('slogan'));
        $meta['short_description'] = $request->get('short_description');
        $meta['demo_video_urls'] = array_filter(explode("\r\n", $request->get('demo_video_urls')), 'is_valid_url');

        $seo['title'] = $request->get('seo_title');
        $seo['description'] = $request->get('seo_description');

        $product->meta = $meta;
        $product->seo = $seo;
        $product->description = $request->get('description');
        $product->save();

        return JsonResponse::success('اطلاعات با موفقیت ذخیره شد');
    }

    public function quickPay(Request $request, Product $product)
    {
        QuickPayProductValidator::validateOrFail($request->all());

        $meta = $product->meta;
        $meta['quick_pay_link'] = ProductQuickPayService::explode($request->quick_pay_link);

        $product->update([
            'meta' => $meta,
        ]);

        return JsonResponse::success('اطلاعات با موفقیت ذخیره شد');
    }

    public function uploadToStreamService(Request $request, Product $product)
    {
        if ($request->get('confirm') !== 'true') {
            return JsonResponse::unprocessableEntity('لطفا تیک اطمینان انتقال را بزنید');
        }

        if (! $product->stream_id) {
            return JsonResponse::badRequest('محصول به سرویس استریم متصل نیست');
        }

        try {
            ProductToStreamJob::dispatch($product);
        } catch (BusinessException $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success(
            sprintf('در حال انتقال جلسات به سرویس %s', config('services.video_streaming.provider'))
        );
    }

    public function getForSelect(Request $request)
    {
        $searchKey = $request->get('s');
        $key = $request->get('key', 'id');
        $value = $request->get('value', 'title');

        $data = (new ProductsFilter())
            ->select(["{$key} as key", "{$value} as value"])
            ->search($searchKey)
            ->latest()
            ->paginate($request->get('p', config('pagination.default_per_page')));

        return JsonResponse::success('', compact('data'));
    }
}
