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

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Repositories\ProductItemRepository;

class ProductItemLockService
{
    private int $lastAccessOrder;

    public function __construct(
        private Enrollment $enrollment
    ) {
        if ('lms_product_items' === $enrollment->entity_type || !$enrollment->id) {
            return;
        }
        $items = resolve(ProductItemRepository::class)
            ->where('product_id', $enrollment->entity_id)
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereNotNull('published_at')
            ->whereHas('parent', static fn ($query) => $query->whereNotNull('published_at'))
            ->orderBy('order')
            ->get(['order'])
        ;

        $itemsCount = $items->count();

        if (0 === $itemsCount) {
            $this->lastAccessOrder = 0;

            return;
        }

        $nthItems = ($itemsCount * $enrollment->access_percent) / 100;

        $this->lastAccessOrder = $nthItems >= 1 ? $items->slice($nthItems - 1)->first()->order : 0;
    }

    public function isLock(ProductItem $productItem): bool
    {
        if ('lms_product_items' === $this->enrollment->entity_type || !$this->enrollment->id) {
            return $productItem->parent_id !== $this->enrollment->entity_id;
        }

        return $productItem->order > $this->lastAccessOrder;
    }
}
