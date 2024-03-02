<?php

namespace App\Modules\LMS\Product\Services;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Repositories\ProductItemRepository;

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
        foreach ($productItemIdsSorted as $position => $productItemId) {
            $this->productItemRepository->newQuery()->update([
                'order' => intval($position) + 1
            ], $productItemId);
        }
    }
}