<?php

namespace App\Modules\LMS\Product\Http\Controllers;

use App\Core\Access\AccessService;
use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\Darbaan\DarbaanService;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Services\VideoStream\VideoStream;
use App\Core\General\Utilities\Ip;
use App\Core\Persona\Entities\Persona;
use App\Core\SuperType\Entities\SuperType;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\Positions;
use App\Modules\LMS\Enrollment\Entities\ChapterEnrollment;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Product\DTOs\ProductScreenDTO;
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
use App\Modules\LMS\Product\Services\ProductSearchService;
use App\Modules\LMS\Product\Validators\Product\DeleteProductValidator;
use App\Modules\LMS\Product\Validators\Product\SetColorValidator;
use App\Modules\LMS\Product\Validators\Product\UploadBannerValidator;
use App\Modules\LMS\Product\Validators\Product\UploadCatalogueValidator;
use App\Modules\LMS\Product\Validators\Product\UploadIntroVideoValidator;
use App\Modules\Support\Entities\Community;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Modules\LMS\Shared\Services\EnrollmentWizard;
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
                'items as published_chapters_count' => function($query) {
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

    public function importChapters(Request $request, Product $product)
    {
        $chapterIds = $request->get('chapters');
        $chapters = ProductItem::whereIn('id', $chapterIds)->get();

        foreach ($chapters as $sourceChapter) {
            $params = [
                'root_item' => $sourceChapter->id,
                'type' => $sourceChapter->type,
                'title' => $sourceChapter->title,
                'order' => $product->items->max('order') + 1,
                'created_by' => $sourceChapter->created_by,
                'description' => $sourceChapter->description
            ];
            $newChapter = $product->items()->create($params);

            $itemOrder = 1;
            foreach ($sourceChapter->items as $sourceItem) {
                $params = [
                    'root_item' => $sourceItem->id,
                    'parent_id' => $newChapter->id,
                    'type' => $sourceItem->type,
                    'title' => $sourceItem->title,
                    'order' => $product->items->max('order') + ($itemOrder++),
                    'created_by' => $sourceItem->created_by,
                    'description' => $sourceItem->description
                ];
                $newItem = $product->items()->create($params);

                foreach ($sourceItem->attachments as $attachment) {
                    $newItem->attachments()->save($attachment);
                }

            }
        }

        return JsonResponse::success('سرفصل ها اضافه شدند');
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

    public function showProduct(Request $request, string $slug, ProductItem $productItem = null)
    {
        if (is_null($productItem)) {
            return $this->showVideoItem($request, $slug, $productItem);
        }

        return $this->showVideoItem($request, $slug, $productItem);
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

        return WebResponse::view(
            'modules.lms.product.form-upload-catalogue-banner',
            compact('seo', 'meta', 'product', 'deleteCode', 'channels')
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

    private function showVideoItem(Request $request, string $slug, ProductItem $productItem = null)
    {
        $isIndexProduct = is_null($productItem);
        $user = UserService::user();
        $darbaan = new DarbaanService();

        try {
            $data = $this->checkVideoScreenConditions($slug, $request->getClientIp(), $productItem);
            $darbaan->verify($user->id, $productItem->id);
            $productItemId = is_null($productItem->equal_to) ? $productItem->id : $productItem->equal_to;
            $userItem = UserItem::findByItemAndUser($user->id, $productItemId);
            $userTokenForFileUpload = generateStorageJWTToken($user->id);

            if ($user->can('manage_options')) {
                $wizard = EnrollmentWizard::fromUserAndProduct($user->id, $data['product']);
            } else {
                $wizard = EnrollmentWizard::fromEnrollment($data['enrollment']);
            }

            $chapters = $wizard->getChaptersWithLogs();
            $stats = $wizard->getStats();

            $productScreenDTO = ProductScreenDTO::fromController([
                'user' => $user,
                'product' => $data['product'],
                'productItem' => $productItem,
                'chapters' => $chapters,
                'stats' => $stats,
                'userItem' => $userItem,
                'userToken' => $userTokenForFileUpload,
                'enrollment' => $data['enrollment'],
                'isIndexProduct' => $isIndexProduct,
            ]);

            return WebResponse::view('modules.lms.product.screen.course.index', compact('productScreenDTO'));
        } catch (Exception $exception) {
            return WebResponse::view('modules.lms.errors.access', ['errorMessage' => $exception->getMessage()]);
        }
    }

    private function showKataItem(Request $request, ProductItem $productItem)
    {
        /** @var Question $kata */
        $kata = Question::query()->where('product_item_id', $productItem->id)->first();
        if ($request->get('start') && is_null($kata->answerForUser(UserService::user()))) {
            $kata->answer(UserService::user())->save();
        }
        $answer = $kata->answerForUser(UserService::userId());
        return WebResponse::view('modules.lms.assessment.kata.screen', compact('productItem', 'kata', 'answer'));
    }

    private function checkVideoScreenConditions(string $slug, string $clientIp, ProductItem $productItem = null): array
    {
        $user = UserService::user();

        /** @var Product $product */
        $product = Product::query()
            ->with([
                'items' => function ($query) {
                    $query->whereNotNull('published_at');
                }
            ])
            ->where('slug', $slug)->first();

        if (!$product) {
            throw ProductApplicationException::couldNotFindProductItem();
        }
        if (!$product->hasNonChapterPublishedItems()) {
            throw ProductApplicationException::couldNotAccessProductItemCauseOfProductDoesNotHaveAnyItem();
        }

        $enrollment = Enrollment::findByUserAndProduct($user->id, $product->id);

        if (is_null($productItem)) {
            $productItem = $product->firstItem()->id;
        }

        if (!$enrollment && !AccessService::isAdmin()) {
            if (ChapterEnrollment::exists($user->id, $productItem->parent_id)) {
                WebResponse::redirect("/app/chapter/$productItem->parent_id/item/$productItem->id");
            }
            throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
        }

        if ($enrollment && !$product->isAvailableForEnrollment($enrollment)) {
            throw ProductApplicationException::couldNotAccessProductItemCauseOfProductDoesNotHaveAnyItem();
        }

        if ($productItem) {
            UserItem::visited($user, $productItem, Ip::fromString($clientIp));
        }

        return [
            'product' => $product,
            'enrollment' => $enrollment,
        ];
    }

    private function addDefaultItemsIfItIsAssessment(Request $request, Product $product, ProductItem $chapter, $type)
    {
        $certificationItems = ProductItemType::certificationDefaultItems();

        if (in_array($type, [ProductItemType::Assessment, ProductItemType::Contest])) {
            $request->add(['course_id' => $product->id]);
            foreach ($certificationItems as $order => $item) {
                if ($item['type'] == 'quiz') {
                    if (in_array($item['type'] . $order, $request->get('certificationItems'))) {
                        $request->add(['type' => $item['type'], 'title' => $item['title'], 'chapter_id' => $chapter->id]);
                        $this->addItem($request);
                    }
                } else {
                    if (in_array($item['type'], $request->get('certificationItems'))) {
                        $request->request->add(['type' => $item['type'], 'title' => $item['title'], 'chapter_id' => $chapter->id]);
                        $this->addItem($request);
                    }
                }
            }
        }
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
}
