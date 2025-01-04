<?php

namespace App\Modules\LMS\Product\Services;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\ProductItem;

class ProductItemLockService
{
    private int $lastAccessOrder;

    public function __construct(private Enrollment $enrollment)
    {
        if ($enrollment->entity_type === 'lms_product_items' || !$enrollment->id) {
            return;
        }
        $items = ProductItem::query()
            ->publishedItems($enrollment->entity_id)
            ->orderBy('order')
            ->get(['order']);

        $itemsCount = $items->count();

        if ($itemsCount === 0) {
            $this->lastAccessOrder = 0;
            return;
        }

        $nthItems = ($items->count() * $enrollment->access_percent) / 100;

        $this->lastAccessOrder = $nthItems > 0 ? $items->slice($nthItems - 1)->first()->order : 0;
    }

    public function isLock(ProductItem $productItem): bool
    {
        if ($this->enrollment->entity_type === 'lms_product_items' || !$this->enrollment->id) {
            return $productItem->parent_id !== $this->enrollment->entity_id;
        }
        return $productItem->order > $this->lastAccessOrder;
    }
}
