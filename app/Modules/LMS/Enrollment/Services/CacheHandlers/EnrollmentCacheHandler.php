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

namespace App\Modules\LMS\Enrollment\Services\CacheHandlers;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Services\ProductItemNavigationService;
use App\Services\Cache\CacheHandler;
use Illuminate\Database\Eloquent\Model;

class EnrollmentCacheHandler implements CacheHandler
{
    public function __construct(private ProductItemNavigationService $navigationService)
    {
    }

    public function getHostModelID(Model $relatedModel): ?int
    {
        $class = \get_class($relatedModel);
        return match (true) {
            $class === EnrollmentLog::class => (int)$relatedModel->enrollment_id,
            default              => null
        };
    }

    public function lastSeenItem(int $enrollmentId, string $eventName): array
    {
        $enrollment = Enrollment::withoutEvents(fn () => Enrollment::query()->with('entity')->find($enrollmentId));
        $enrollmentLog = EnrollmentLog::query()
            ->where('enrollment_id', $enrollmentId)
            ->whereNotNull('last_visited_at')
            ->whereHas('productItem', fn ($query) => $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading]))
            ->orderByDesc('last_visited_at')
            ->first()
        ;

        $productItem = $enrollmentLog?->productItem;

        if (!$enrollmentLog || !$productItem) {
            $product = $enrollment?->entity instanceof Product ? $enrollment?->entity : $enrollment?->entity?->product;
            if (! $product) {
                return [];
            }
            $productItem = $this->navigationService->firstCourseOfProduct($product);
            if (! $productItem) {
                return [];
            }
        }

        return [
            'item_id'   => $productItem->id,
            'item_type' => $productItem->getMorphClass(),
            'title'     => $productItem->title,
            'date'      => $enrollmentLog->last_visited_at ?? now(),
        ];
    }

    public function lastCompletedItem(int $enrollmentId, string $eventName): array
    {
        $enrollment = Enrollment::withoutEvents(fn () => Enrollment::query()->with('entity')->find($enrollmentId));
        $enrollmentLog = EnrollmentLog::query()
            ->where('enrollment_id', $enrollmentId)
            ->whereNotNull('completed_at')
            ->whereHas('productItem', fn ($query) => $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading]))
            ->orderByDesc('completed_at')
            ->first()
        ;

        $productItem = $enrollmentLog?->productItem;

        if (!$enrollmentLog || !$productItem) {
            $product = $enrollment?->entity instanceof Product ? $enrollment?->entity : $enrollment?->entity?->product;
            if (! $product) {
                return [];
            }
            $productItem = $this->navigationService->firstCourseOfProduct($product);
            if (! $productItem) {
                return [];
            }
        }

        return [
            'item_id'   => $productItem->id,
            'item_type' => $productItem->getMorphClass(),
            'title'     => $productItem->title,
            'date'      => $enrollmentLog->completed_at ?? now(),
        ];
    }

    public function completedItemCount(int $enrollmentId, string $eventName): int
    {
        return EnrollmentLog::query()
            ->where('enrollment_id', $enrollmentId)
            ->whereNotNull('completed_at')
            ->whereHas('productItem', fn ($query) => $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading]))
            ->count()
        ;
    }
}
