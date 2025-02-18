<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\LMS\Product\Services;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Repositories\ProductItemRepository;
use Illuminate\Support\Facades\DB;

class ProductItemSortService
{
    public function __construct(
        private ProductItemRepository $productItemRepository
    ) {
    }

    public function sort(Product $product, array $productItemIdsSorted = []): void
    {
        if (empty($productItemIdsSorted)) {
            $productItemIdsSorted = $this->getSortedProductItemIds($product->id);
        }

        if (empty($productItemIdsSorted)) {
            return;
        }

        $this->updateProductItemOrder($productItemIdsSorted);
    }

    private function getSortedProductItemIds(int $productId): array
    {
        $productItemIdsSorted = [];

        $chapters = $this->productItemRepository
            ->newQuery()
            ->where('product_id', $productId)
            ->where('parent_id', null)
            ->with([
                'items' => static fn ($query) => $query->select(['id', 'parent_id', 'product_id'])->orderBy('order')->orderBy('id'),
            ])
            ->orderBy('order')
            ->orderBy('id')
            ->get(['id', 'parent_id', 'product_id'])
        ;

        foreach ($chapters as $chapter) {
            $productItemIdsSorted[] = [
                'id'        => $chapter->id,
                'parent_id' => null,
            ];
            foreach ($chapter->items as $publishedItem) {
                $productItemIdsSorted[] = [
                    'id'        => $publishedItem->id,
                    'parent_id' => $chapter->id,
                ];
            }
        }

        return $productItemIdsSorted;
    }

    private function updateProductItemOrder(array $productItemIdsSorted): void
    {
        $ids         = [];
        $orderCases  = '';
        $parentCases = '';
        foreach ($productItemIdsSorted as $position => $array) {
            $ids[]    = $id = $array['id'];
            $parentId = $array['parent_id'];
            $orderCases  .= sprintf(' WHEN id = %d THEN %d ', $id, $position + 1);
            $parentCases .= sprintf(' WHEN id = %d THEN %s ', $id, null === $parentId ? 'NULL' : $parentId);
        }

        $orderQuery  = sprintf('CASE %s END', $orderCases);
        $parentQuery = sprintf('CASE %s END', $parentCases);

        $this->productItemRepository->newQuery()
            ->whereIn('id', $ids)
            ->updateAll([
                'order'     => DB::raw($orderQuery),
                'parent_id' => DB::raw($parentQuery),
            ])
        ;
    }
}
