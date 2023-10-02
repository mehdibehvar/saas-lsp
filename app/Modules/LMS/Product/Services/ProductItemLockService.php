<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\General\Utilities\PercentageCalculation;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;

class ProductItemLockService
{
    private ?int $totalProductPublishedItemsCount = null;
    private ?int $totalProductPublishedChaptersCount = null;

    public function isLock(Enrollment $enrollment, ProductItem $productItem): bool
    {
        if ($enrollment->entity_id != $productItem->product_id) {
            throw new \InvalidArgumentException('Enrollment does not match with product item');
        }

        if (!in_array($productItem->type, [ProductItemType::Chapter, ProductItemType::Heading])) {
            $totalProductPublishedItemsCount = $this->getTotalProductItemsCount($productItem);
            return $this->handleNonChapterLock($enrollment, $productItem, $totalProductPublishedItemsCount);
        }

        $totalProductPublishedChaptersCount = $this->getTotalProductPublishedChaptersCount($productItem);
        return $this->handleChapterLock($enrollment, $productItem, $totalProductPublishedChaptersCount);
    }

    private function handleChapterLock(Enrollment $enrollment, ProductItem $productItem, $totalProductPublishedChaptersCount): bool
    {
        return PercentageCalculation::part($productItem->order)
                ->whole($totalProductPublishedChaptersCount)
                ->calculate() >= $enrollment->access_percent;
    }

    private function handleNonChapterLock(Enrollment $enrollment, ProductItem $productItem, int $totalProductItemsCount): bool
    {
        return PercentageCalculation::part($productItem->order)
                ->whole($totalProductItemsCount)
                ->calculate() >= $enrollment->access_percent;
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

    private function getTotalProductPublishedChaptersCount(ProductItem $productItem): int
    {
        if (!$this->totalProductPublishedChaptersCount) {
            $this->totalProductPublishedChaptersCount = ProductItem::query()
                ->where('product_id', $productItem->product_id)
                ->whereIn('type', [ProductItemType::Chapter])
                ->whereNotNull('published_at')
                ->count();
        }

        return $this->totalProductPublishedChaptersCount;
    }
}
