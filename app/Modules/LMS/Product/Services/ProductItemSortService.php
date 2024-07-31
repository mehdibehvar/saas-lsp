<?php

namespace App\Modules\LMS\Product\Services;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Repositories\ProductItemRepository;
use Illuminate\Support\Facades\DB;

class ProductItemSortService
{
    public function __construct(private ProductItemRepository $productItemRepository)
    {
    }

    public function sort(Product $product, array $productItemIdsSorted = []): void
    {
        if (empty($productItemIdsSorted)) {
            $productItems = $this->productItemRepository
                ->newQuery()
                ->where('product_id', $product->id)
                ->where('parent_id', null)
                ->whereNot('published_at', null)
                ->with([
                    'publishedItems' => fn ($query) => $query->select(['id', 'parent_id', 'product_id'])->orderBy('order')->orderBy('id')
                ])
                ->orderBy('order')
                ->orderBy('id')
                ->get(['id', 'parent_id', 'product_id']);

            foreach ($productItems as $productItem) {
                $productItemIdsSorted[] = $productItem->id;
                foreach ($productItem->publishedItems as $publishedItem) {
                    $productItemIdsSorted[] = $publishedItem->id;
                }
            }
        }

        if (empty($productItemIdsSorted)) {
            return;
        }

        $ids = [];
        $cases = '';
        foreach ($productItemIdsSorted as $position => $id) {
            $ids[] = $id;
            $cases .= sprintf(' WHEN id = %d THEN %d ', $id, $position + 1);
        }
        $build_query = sprintf("CASE %s END", $cases);

        $this->productItemRepository->newQuery()->whereIn('id', $ids)->updateAll([
            'order' => DB::raw($build_query)
        ]);
    }
}