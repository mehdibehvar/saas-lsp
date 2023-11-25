<?php

namespace App\Modules\LMS\Product\Services;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\ProductItem;

class ProductItemLockService
{
    private int $lastAccessOrder;

    public function __construct(Enrollment $enrollment)
    {
        $items = ProductItem::query()
            ->publishedItems($enrollment->entity_id)
            ->orderBy('order')
            ->get(['order']);

        $nthItems = ($items->count() * $enrollment->access_percent) / 100;

        $this->lastAccessOrder = $items->slice($nthItems - 1)->first()->order;
    }

    public function isLock(ProductItem $productItem): bool
    {
        return $productItem->order > $this->lastAccessOrder;
    }
}
