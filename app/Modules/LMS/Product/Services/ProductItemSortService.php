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
            $productItemIdsSorted = $this->productItemRepository
                ->where('product_id', $product->id)
                ->orderBy('order')
                ->orderBy('id')
                ->pluck('id')
                ->toArray();
        }
        foreach ($productItemIdsSorted as $position => $productItemId) {
            $this->productItemRepository->newQuery()->update([
                'order' => intval($position) + 1
            ], $productItemId);
        }
    }
}