<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\General\Utilities\PercentageCalculation;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;

class ProductItemLockService
{
    private ?int $totalProductPublishedItemsCount = null;

    public function isLock(Enrollment $enrollment, ProductItem $productItem): bool
    {
        if ($enrollment->entity_id != $productItem->product_id) {
            throw new \InvalidArgumentException('Enrollment does not match with product item');
        }

        $totalProductPublishedItemsCount = $this->getTotalProductItemsCount($productItem);
        return $this->handleNonChapterLock($enrollment, $productItem, $totalProductPublishedItemsCount);
    }

    private function handleNonChapterLock(Enrollment $enrollment, ProductItem $productItem, int $totalProductItemsCount): bool
    {
        if($productItem->type == ProductItemType::Chapter){
            $firstItemOfChapter = $productItem->firstItemOfChapter();
            return PercentageCalculation::part($firstItemOfChapter->order)
                    ->whole($totalProductItemsCount)
                    ->calculate() > $enrollment->access_percent;
        }

        return PercentageCalculation::part($productItem->order)
                ->whole($totalProductItemsCount)
                ->calculate() > $enrollment->access_percent;
    }

    private function getTotalProductItemsCount(ProductItem $productItem): int
    {
        if (!$this->totalProductPublishedItemsCount) {
            $this->totalProductPublishedItemsCount = ProductItem::query()
                ->publishedItems($productItem->product_id)
                ->count();
        }

        return $this->totalProductPublishedItemsCount;
    }
}
