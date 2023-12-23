<?php

namespace App\Modules\LMS\Product\Services;

use App\Exceptions\LSPInvalidData;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\General\Contracts\RichCollector;
use App\Core\General\Contracts\RichCollectorDTOs;
use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\Ip;
use App\Core\General\Utilities\PercentageCalculation;
use App\Core\User\Facades\UserService;
use App\Core\User\Http\Resources\UserResourceCollection;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Product\DTOs\DemoVideosDTO;
use App\Modules\LMS\Product\DTOs\ProductParamDTO;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Modules\LMS\Product\Http\Controllers\API\V1\ProductEditorController;
use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use App\Modules\LMS\Product\Http\Resources\ChapterResourceCollection;
use App\Modules\LMS\Product\Http\Resources\ProductItemResourceCollection;
use App\Modules\LMS\Product\Http\Resources\ProductsResource;
use App\Modules\LMS\QC\Enums\ReviewType;
use App\Modules\LMS\QC\Http\Filters\ReviewFilter;
use App\Modules\Support\Http\Filters\TopicsFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductRichCollector extends RichCollector
{
    private ProductEditorController $productEditorController;

    public function __construct()
    {
        $this->productEditorController = new ProductEditorController();
    }

    public function list(Request $request)
    {
        $apiDto = APIDTO::fromRequest($request);
        $productsFilter = (new ProductsFilter())
            ->withCount([
                'items as published_items_count_without_chapters_and_headings' => function ($query) {
                    $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                        ->whereNotNull('published_at');
                },
                'enrollments'])
            ->with(['terms'])
            ->onSale();
        $products = $apiDto->filterInstance($productsFilter);

        if ($request->has('condition')) {
            foreach ($request->get('condition') as $method => $condition) {
                $products->{$method}(($condition[0] ?? null), ($condition[1] ?? null), ($condition[2] ?? null));
            }
        }

        if ($request->has('order_by')) {
            $products = $products->orderBy('id', $request->get('order_by'));
        }

        if ($request->has('count') and !is_null($request->get('count'))) {
            $products = $products->take($request->get('count'))->get();
            $products = ProductsResource::collection($products);
        } else {
            $products = $products->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());
            ProductsResource::collection($products);
        }

        $this->data['list'] = ($products?->toArray($request) ?? []);
    }

    public function param(Request $request, ProductParamDTO $productParamDTO)
    {
        $productParamService = new ProductParamService($productParamDTO);

        $this->data[$productParamDTO->getAs()] = $productParamService->result();
    }

    public function find(Request $request, array $data)
    {
        $apiDTO = APIDTO::fromRequest($request);
        $product = (new ProductsFilter())
            ->withCount([
                'items as published_items_count_without_chapters_and_headings' => function ($query) {
                    $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                        ->whereNotNull('published_at');
                },
                'enrollments'])
            ->with(array_merge(['terms'], $apiDTO->getWith()))
            ->cloneQuery()
            ->where('slug', $data['id'])
            ->orWhere('id', $data['id'])
            ->first();

        if (!$product) {
            return $this->data['find'] = [];
        }

        $this->data['find'] = (new ProductsResource($product))->toArray($request);
    }

    public function prevItem(Request $request, array $data)
    {
        $productItem = $this->findProductItem($data['product_item_id']);

        $prevItem = (new ProductItemNavigationService())->prevCourse($productItem, UserService::user());

        if (!$prevItem) {
            $this->data['prev_item'] = null;
            return;
        }

        $this->data['prev_item'] = (new ProductItemResourceCollection($prevItem))->toArray($request);
    }

    public function nextItem(Request $request, array $data)
    {
        $productItem = $this->findProductItem($data['product_item_id']);

        $nextItem = (new ProductItemNavigationService())->nextCourse($productItem, UserService::user());

        if (!$nextItem) {
            $this->data['next_item'] = null;
            return;
        }

        $this->data['next_item'] = (new ProductItemResourceCollection($nextItem))->toArray($request);
    }

    public function prevChapter(Request $request, array $data)
    {
        $service = new ProductItemNavigationService();

        $productItem = $this->findProductItem($data['product_item_id']);

        $prevChapter = $service->prevChapter($productItem, UserService::user());

        if (!$prevChapter) {
            $this->data['prev_chapter'] = null;
            return;
        }

        $firstItem = $service->firstCourseOfChapter($prevChapter, UserService::user());
        if ($firstItem) {
            $prevChapter->first_item = $firstItem;
        }

        $this->data['prev_chapter'] = (new ChapterResourceCollection($prevChapter, false))->toArray($request);
    }

    public function nextChapter(Request $request, array $data)
    {
        $service = new ProductItemNavigationService();

        $productItem = $this->findProductItem($data['product_item_id']);

        $nextChapter = $service->nextChapter($productItem, UserService::user());

        if (!$nextChapter) {
            $this->data['next_chapter'] = null;
            return;
        }

        $firstItem = $service->firstCourseOfChapter($nextChapter, UserService::user());
        if ($firstItem) {
            $nextChapter->first_item = $firstItem;
        }

        $this->data['next_chapter'] = (new ChapterResourceCollection($nextChapter, false))->toArray($request);
    }

    public function chapterStats(Request $request, array $data)
    {
        $userId = UserService::user()->id;
        if (!$data['product_id'] instanceof Product) {
            $data['product'] = Product::find($data['product_id']);
        } else {
            $data['product'] = $data['product_id'];
        }

        if (!$data['chapter_id'] instanceof ProductItem) {
            $data['productItem'] = ProductItem::find($data['chapter_id']);
        } else {
            $data['productItem'] = $data['chapter_id'];
        }

        $enrollment = Enrollment::findByUserAndProduct($userId, $data['product']->id);
        if (is_null($enrollment)) {
            throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
        }

        $progressPercent = EnrollmentLog::query()
            ->where('enrollment_id', $enrollment->id)
            ->where('product_item_id', $data['productItem']->id)
            ->where('user_id', $userId)
            ->first()?->progress_percent ?? 0;

        $this->data['chapter_stats'] = [
            'chapter_complete_percentage' => $progressPercent,
        ];
    }

    public function chapters(Request $request, array $data)
    {
        $product = $this->findProduct($data['product_id']);

        $with = [];
        if (isset($data['with']) and is_array($data['with'])) {
            $with = $data['with'];
        } elseif (isset($data['with']) and is_string($data['with'])) {
            $with = json_decode($data['with'], true) ?? [];
        }

        $chapters = $this->productEditorController->getAllItemsAsFlat($product, [
            ProductItemType::Chapter,
            ProductItemType::Contest,
            ProductItemType::Assessment
        ], true, $with, false);

        foreach ($chapters['items'] as $key => $chapter) {
            $productItemsCount = count($chapter['items']);
            if (auth('sanctum')->user()) {
                $chapterItemLogsCount = EnrollmentLog::query()
                    ->where('user_id', auth('sanctum')->user()->id)
                    ->whereIn('product_item_id', collect($chapter['items'])->pluck('id')->toArray())
                    ->count();
                $chapters['items'][$key]['progress_percent'] = PercentageCalculation::part($chapterItemLogsCount)->whole($productItemsCount)->calculate();
            }

            foreach ($chapter['items'] as $itemKey => $item) {
                $currentItemAttachmentDuration = json_decode($item['payload'], true)['attachment_duration_sum'] ?? 0;
                $chapters['items'][$key]['items'][$itemKey]['attachment_duration_sum'] = $currentItemAttachmentDuration;
            }

            $chapters['items'][$key]['items_count'] = $productItemsCount;
            $chapters['items'][$key]['attachment_duration_sum'] = json_decode($chapter['payload'], true)['attachment_duration_sum'] ?? 0;
        }

        $this->data['chapters'] = $chapters;
    }

    public function productItemTopics(Request $request, array $data)
    {
        $topicsFilter = new TopicsFilter();
        $topics = $topicsFilter
            ->withCount('replies')
            ->with(['creator', 'attachments', 'community', 'lastReplier', 'resolver'])
            ->search(($data['s'] ?? null))
            ->entityItem($data['entity_type'], $data['entity_id'])
            ->paginate($data['per_page'] ?? config('pagination.default_per_page'));

        $topics->each(function ($topic) {
            $topic->uri = $topic->uri;
        });

        $this->data['topics'] = $topics->toArray();
    }

    public function productItemReviews(Request $request, array $data)
    {
        if (!in_array($data['type'], [ReviewType::ItemReview->value, ReviewType::ProductReview->value])) {
            return JsonResponse::notFound('');
        }

        $reviewFilter = new ReviewFilter();
        $review = $reviewFilter
            ->with(
                is_array($data['with']) ? $data['with'] : (json_decode($data['with'], true) ?? [])
            )
            ->cloneQuery();

        if ($data['type'] == ReviewType::ItemReview->value) {
            $review = $review->where('type', ReviewType::ItemReview->value)->where('item_id', $data['id'])->get();
        } else {
            $review = $review->where('type', ReviewType::ProductReview->value)->where('product_id', $data['id'])->get();
        }

        $this->data['reviews'] = $review->toArray();
    }

    public function enrollmentSignalVisited(Request $request, array $data)
    {
        $user = UserService::user();

        $enrollment = Enrollment::findByUserAndProduct($user->id, $data['product_id']);

        EnrollmentLog::visited(ProductItem::find($data['product_item_id']), $enrollment, $user, new Ip($request->ip()));

        $this->data['enrollment'] = $enrollment;
    }

    public function faculty(Request $request, array $data)
    {
        /** @var null|Product $product */
        if ($data['product_id'] instanceof Product) {
            $product = $data['product_id'];
        } else {
            $product = Product::query()->find($data['product_id']);
        }

        $this->data['faculty'] = [
            'main_teacher' => new UserResourceCollection($product?->mainTeacher()),
            'others' => $product?->allFacultyMembersExceptsMainTeacher(),
        ];
    }

    public function demoVideos(Request $request, DemoVideosDTO $demoVideosDTO)
    {
        /** @var null|Product $product */
        $product = Product::query()->find($demoVideosDTO->getProductId());

        if (!$product) {
            $this->data['demo_videos'] = null;
            return;
        }

        if (isset($product->meta['demo_video_urls']) and !empty($product->meta['demo_video_urls'])) {
            $this->data['demo_videos'] = array_values(array_filter($product->meta['demo_video_urls'], 'is_valid_url'));
            return;
        }

        $demoVideoItems = HasAttachment::query()
            ->join('lms_product_items', 'core_entity_has_attachment.entity_id', '=', 'lms_product_items.id')
            ->join('core_attachments', 'core_attachments.id', '=', 'core_entity_has_attachment.attachment_id')
            ->where('core_entity_has_attachment.entity_type', 'lms_product_items')
            ->where('lms_product_items.product_id', $product->id)
            ->where('lms_product_items.is_demo', 1)
            ->whereNotNull('lms_product_items.published_at')
            ->where('lms_product_items.type', ProductItemType::Video)
            ->where('core_attachments.type', AttachmentType::MAIN_VIDEO)
            ->take(($demoVideosDTO->getVideoCount() ?? 5))
            ->get();

        $demoVideoItems = $demoVideoItems->shuffle();

        $videosLink = [];

        foreach ($demoVideoItems as $item) {
            $videosLink[] = Storage::url($item->url);
        }

        $this->data['demo_videos'] = $videosLink;
    }

    public function stats(Request $request)
    {
        $onSaleProducts = Product::query()
            ->selectRaw('type, COUNT(type) as count')
            ->whereIn('type', ProductType::casesWithName())
            ->where('is_on_sale', true)
            ->groupBy('type')
            ->get()
            ->each(function ($item) {
                $item->type_name = Str::snake($item->type->name);
            })
            ->keyBy('type_name')
            ->toArray();

        $this->data['stats'] = [
            'on_sale_products_count' => $onSaleProducts,
        ];
    }

    public function result(string $key = null): array
    {
        return is_null($key) ? $this->data : ($this->data[$key] ?? []);
    }

    private function findProduct($productId): Product
    {
        $product = Product::find($productId);

        if (!$product) {
            throw new LSPInvalidData('Product not found');
        }

        return $product;
    }

    private function findProductItem($productItemId): ProductItem
    {
        $productItem = ProductItem::find($productItemId);

        if (!$productItem) {
            throw new LSPInvalidData('Product item not found');
        }

        return $productItem;
    }

    public function getDtoOfMethod(string $methodName, array $requestData): ?RichCollectorDTOs
    {
        return match ($methodName) {
            'demoVideos' => DemoVideosDTO::arguments($requestData),
            'param' => ProductParamDTO::init(Request::capture(), $requestData),
            default => null,
        };
    }
}
