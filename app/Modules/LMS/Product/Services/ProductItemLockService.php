<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\General\Utilities\PercentageCalculation;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;

class ProductItemLockService
{
    public function __construct()
    {
    }

    public function isLock(Enrollment $enrollment, ProductItem $productItem): bool
    {
        if (!in_array($productItem->type, [ProductItemType::Chapter, ProductItemType::Heading])) {
            return $this->handleNonChapterLock($enrollment, $productItem);
        }

        return $this->handleChapterLock($enrollment, $productItem);
    }

    private function handleChapterLock(Enrollment $enrollment, ProductItem $productItem): bool
    {
        $productPublishedItemsCount = ProductItem::query()
            ->publishedItems($productItem->product_id)
            ->count();

        return PercentageCalculation::part($productItem->order)
                ->whole($productPublishedItemsCount)
                ->calculate() > $enrollment->access_percent;
    }

    private function handleNonChapterLock(Enrollment $enrollment, ProductItem $productItem): bool
    {
        $totalCount = $productItem
            ->product
            ->publishedItems()
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->count();

        return PercentageCalculation::part($productItem->order)
                ->whole($totalCount)
                ->calculate() > $enrollment->access_percent;
    }
}
