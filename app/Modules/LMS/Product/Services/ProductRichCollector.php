<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\Ip;
use App\Core\General\Utilities\PercentageCalculation;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Http\Controllers\API\V1\ProductEditorController;
use App\Modules\LMS\Product\Http\Filters\ProductItemsFilter;
use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use App\Modules\LMS\Product\Http\Resources\ProductsResource;
use App\Modules\LMS\QC\Enums\ReviewType;
use App\Modules\LMS\QC\Http\Filters\ReviewFilter;
use App\Modules\Support\Http\Filters\TopicsFilter;
use Illuminate\Http\Request;

class ProductRichCollector
{
    private ProductsFilter $productsFilter;
    private ProductItemsFilter $productItemsFilter;
    private ProductEditorController $productEditorController;
    private array $data = [];

    public function __construct()
    {
        $this->productsFilter = new ProductsFilter();
        $this->productItemsFilter = new ProductItemsFilter();
        $this->productEditorController = new ProductEditorController();
    }

    public function search(Request $request)
    {
        $products = $this->productsFilter
            ->applyRequestFilters($request)
            ->search($request->get('s'))
            ->superType($request->get('supertype'))
            ->orderBy('created_at', 'desc')
            ->get();

        $products->each(function ($product) {
            $product->item_type = 'product';
        });

        $productItems = $this->productItemsFilter
            ->search($request->get('s'))
            ->superType($request->get('supertype'))
            ->chapters($request->get('with_chapter') ?? false)
            ->orderBy('lms_product_items.created_at', 'desc')
            ->get();

        $productItems->each(function ($productItem) {
            $productItem->item_type = 'product_item';
        });

        $this->data['search'] = array_merge($products->toArray(), $productItems->toArray());
    }

    public function list(Request $request)
    {
        $apiDto = APIDTO::fromRequest($request);
        $productsFilter = new ProductsFilter();
        $products = $apiDto->filterInstance($productsFilter);

        if ($request->has('condition')) {
            foreach ($request->get('condition') as $method => $condition) {
                $products->{$method}(($condition[0] ?? null), ($condition[1] ?? null), ($condition[2] ?? null));
            }
        }

        if ($request->has('order_by')) {
            $products = $products->orderBy('id', $request->get('order_by'));
        }

//        ->where('status', ProductStatus::Completed)
        $products = $products->where('is_on_sale', 1);

        if ($request->has('count') and !is_null($request->get('count'))) {
            $products = $products->take($request->get('count'))->get();
            $products = ProductsResource::collection($products);
        } else {
            $products = $products->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());
            ProductsResource::collection($products);
        }

        $this->data['list'] = ($products?->toArray($request) ?? []);
    }

    public function param(Request $request)
    {
        $exceptList = [
            'with', 'per_page', 'page', 'utm_medium',
            'categories', 'order-by', 'persona', 'utm_source',
            'product_type', 's', 'dir', 'utm_campaign'
        ];
        $products = (new ProductsFilter())
            ->with($request->get('with') ?? [])
            ->search($request->get('s'))
            ->queryParams($request->except($exceptList) ?? [])
            ->terms($request->get('categories'))
            ->filter(['persona' => $request->get('persona'), 'product_type' => $request->get('product_type')]);

        if ($request->has('order-by')) {
            $products = $products->orderBy($request->get('order-by'), $request->get('dir') ?? 'asc');
        }

        $products = $products->cloneQuery()
            ->where('is_on_sale', 1)
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'), ['*'], 'page', $request->get('page'));

        ProductsResource::collection($products);

        $this->data['param'] = ($products?->toArray() ?? []);
    }

    public function find(Request $request, array $data)
    {
        $apiDTO = APIDTO::fromRequest($request);
        $productsFilter = new ProductsFilter();
        $product = $productsFilter
            ->with($apiDTO->getWith())
            ->cloneQuery()
            ->orWhere('slug', $data['id'])
            ->orWhere('id', $data['id'])
            ->where('is_on_sale', 1)
            ->first();

        if (!$product) {
            return $this->data['find'] = null;
        }

        $this->data['find'] = (new ProductsResource($product))->toArray($request);
    }

    public function nextItem(Request $request, array $data)
    {
        if (!$data['product_id'] instanceof Product) {
            $data['product'] = Product::find($data['product_id']);
        } else {
            $data['product'] = $data['product_id'];
        }
        if (!$data['product_item_id'] instanceof ProductItem) {
            $data['productItem'] = ProductItem::find($data['product_item_id']);
        } else {
            $data['productItem'] = $data['product_item_id'];
        }

        if ($data['productItem']->type == ProductItemType::Chapter) {
            $this->data['next_item'] = $data['product']->nextChapter($data['productItem'])?->toArray() ?? [];
        } else {
            $this->data['next_item'] = $data['product']->nextItem($data['productItem'])?->toArray() ?? [];
        }
    }

    public function nextChapter(Request $request, array $data)
    {
        if (!$data['product_id'] instanceof Product) {
            $data['product'] = Product::find($data['product_id']);
        }
        if (!$data['product_item_id'] instanceof ProductItem) {
            $data['productItem'] = ProductItem::find($data['product_item_id']);
        }

        $nextChapter = $data['product']->nextChapter($data['productItem']);
        if($nextChapter){
            $nextChapter->first_item = $nextChapter->firstItemOfChapter()?->toArray();
        }
        $this->data['next_chapter'] = $nextChapter?->toArray() ?? [];
    }

    public function prevItem(Request $request, array $data)
    {
        if (!$data['product_id'] instanceof Product) {
            $data['product'] = Product::find($data['product_id']);
        } else {
            $data['product'] = $data['product_id'];
        }
        if (!$data['product_item_id'] instanceof ProductItem) {
            $data['productItem'] = ProductItem::find($data['product_item_id']);
        } else {
            $data['productItem'] = $data['product_item_id'];
        }

        if ($data['productItem']->type == ProductItemType::Chapter) {
            $this->data['prev_item'] = $data['product']->prevChapter($data['productItem'])?->toArray() ?? [];
        } else {
            $this->data['prev_item'] = $data['product']->prevItem($data['productItem'])?->toArray() ?? [];
        }
    }

    public function prevChapter(Request $request, array $data)
    {
        if (!$data['product_id'] instanceof Product) {
            $data['product'] = Product::find($data['product_id']);
        }
        if (!$data['product_item_id'] instanceof ProductItem) {
            $data['productItem'] = ProductItem::find($data['product_item_id']);
        }

        $prevChapter = $data['product']->prevChapter($data['productItem']);
        if($prevChapter){
            $prevChapter->first_item = $prevChapter->firstItemOfChapter()?->toArray();
        }
        $this->data['prev_chapter'] = $prevChapter?->toArray() ?? [];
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
        $product = ($data['product_id'] instanceof Product) ? $data['product_id'] : Product::find($data['product_id']);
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
                $chapters['items'][$key]['progress_percent'] = PercentageCalculation::twoNumber($chapterItemLogsCount, $productItemsCount);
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
        /* @var ?Product $product */
        if ($data['product_id'] instanceof Product) {
            $product = $data['product_id'];
        } else {
            $product = Product::query()->find($data['product_id']);
        }

        $this->data['faculty'] = [
            'main_teacher' => $product?->mainTeacher(),
            'others' => $product?->allFacultyMembersExceptsMainTeacher(),
        ];
    }

    public function demoVideos(Request $request, array $data)
    {
        /* @var ?Product $product */
        if ($data['product_id'] instanceof Product) {
            $product = $data['product_id'];
        } else {
            $product = Product::query()->find($data['product_id']);
        }

        if (!$product) {
            $this->data['demo_videos'] = null;
            return;
        }

        $demoVideos = $product
            ->items()
            ->with(['attachments'])
            ->where('type', ProductItemType::Video)
            ->where('is_demo', 1)
            ->inRandomOrder()
            ->take(($data['count'] ?? 7))
            ->get()
            ->toArray();

        $this->data['demo_videos'] = $demoVideos;
    }

    public function result(string $key = null): array
    {
        return is_null($key) ? $this->data : $this->data[$key];
    }
}
