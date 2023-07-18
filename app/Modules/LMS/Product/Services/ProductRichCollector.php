<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\PercentageCalculation;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Http\Controllers\API\V1\ProductEditorController;
use App\Modules\LMS\Product\Http\Filters\ProductItemsFilter;
use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use App\Modules\LMS\Product\Http\Resources\ProductsResource;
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

        if ($request->has('order_by')) {
            $products = $products->orderBy('id', $request->get('order_by'));
        }

        $products = $products->where('status', ProductStatus::Completed)->where('is_on_sale', 1);

        if ($request->has('count') and !is_null($request->get('count'))) {
            $products = $products->take($request->get('count'))->get();
        } else {
            $products = $products->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());
        }

        ProductsResource::collection($products);

        $this->data['list'] = ($products?->toArray() ?? []);
    }

    public function param(Request $request)
    {
        $exceptList = ['with', 'per_page', 'page', 'categories', 'order-by', 'persona', 'product_type', 's'];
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

    public function getNextItem(Request $request, Product $product, $productItemId)
    {
        $productItem = ProductItem::find($productItemId);
        if ($productItem->type == ProductItemType::Chapter) {
            $this->data['next_item'] = $product->nextChapter($productItem)?->toArray() ?? [];
        } else {
            $this->data['next_item'] = $product->nextItem($productItem)?->toArray() ?? [];
        }
    }

    public function getPrevItem(Request $request, Product $product, $productItemId)
    {
        $productItem = ProductItem::find($productItemId);
        if ($productItem->type == ProductItemType::Chapter) {
            $this->data['prev_item'] = $product->prevChapter($productItem)?->toArray() ?? [];
        } else {
            $this->data['prev_item'] = $product->prevItem($productItem)?->toArray() ?? [];
        }
    }

    public function getChapterStats(Request $request, Product $product, ProductItem $productItem)
    {
        $userId = $request->user()->id;
        $enrollment = Enrollment::findByUserAndProduct($userId, $product->id);
        if (is_null($enrollment)) {
            throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
        }

        $enrollmentLogs = collect();

        $chapterItems = $product
            ->items()
            ->where('parent_id', $productItem->id)
            ->get()
            ->each(function ($item) use ($userId, $enrollment, $enrollmentLogs) {
                $enrollmentLogs->push(
                    EnrollmentLog::where('user_id', $userId)
                        ->where('product_item_id', $item->id)
                        ->where('enrollment_id', $enrollment->id)
                        ->first()
                );
            });

        $enrollmentLogs = $enrollmentLogs->reject(function ($value) {
            return $value === null;
        });

        $this->data['chapter_stats'] = [
            'chapter_complete_percentage' => PercentageCalculation::twoNumber($enrollmentLogs->count(), $chapterItems->count())
        ];
    }

    public function chapters(Request $request, Product $product)
    {
        $chapters = $this->productEditorController->getAllItemsAsFlat($product, [
            ProductItemType::Chapter,
            ProductItemType::Contest,
            ProductItemType::Assessment
        ], true, ($request->has('with') ? json_decode($request->get('with')) : []));

        unset($chapters['stats']);

        foreach ($chapters['items'] as $key => $chapter) {
            $productItemsCount = count($chapter['items']);
            if (auth('sanctum')->user()) {
                $chapterItemLogsCount = EnrollmentLog::query()
                    ->where('user_id', auth('sanctum')->user()->id)
                    ->whereIn('product_item_id', collect($chapter['items'])->pluck('id')->toArray())
                    ->count();
                $chapters['items'][$key]['progress_percent'] = PercentageCalculation::twoNumber($chapterItemLogsCount, $productItemsCount);
            }
            $chapterItemsAttachmentsDuration = 0;

            foreach ($chapter['items'] as $itemKey => $item) {

                $attachmentIds = \App\Core\Attachment\Entities\HasAttachment::where('entity_type', 'lms_product_items')
                    ->where('entity_id', $item['id'])
                    ->pluck('attachment_id')->toArray();

                $currentItemAttachmentDuration = Attachment::findMany($attachmentIds)->sum('duration');
                $chapterItemsAttachmentsDuration += $currentItemAttachmentDuration;
                $chapters['items'][$key]['items'][$itemKey]['attachment_duration_sum'] = $currentItemAttachmentDuration;
            }

            $chapters['items'][$key]['items_count'] = $productItemsCount;
            $chapters['items'][$key]['attachment_duration_sum'] = $chapterItemsAttachmentsDuration;
        }

        $this->data['chapters'] = $chapters;
    }

    public function result(string $key = null): array
    {
        return is_null($key) ? $this->data : $this->data[$key];
    }
}
