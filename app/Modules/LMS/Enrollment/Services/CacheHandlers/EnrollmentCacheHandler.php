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

use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use Illuminate\Database\Eloquent\Model;

class EnrollmentCacheHandler
{
    public function relationId(Model $relatedModel): ?int
    {
        return match (\get_class($relatedModel)) {
            EnrollmentLog::class => $relatedModel->enrollment_id,
            default              => null
        };
    }

    public function lastSeenItem(EnrollmentLog $enrollmentLog, string $eventName): array
    {
        $productItem = $enrollmentLog->productItem;

        return [
            'item_id'   => $productItem->id,
            'item_type' => $productItem->getMorphClass(),
            'title'     => $productItem->title,
            'date'      => $enrollmentLog->last_visited_at,
        ];
    }

    public function lastCompletedItem(EnrollmentLog $enrollmentLog, string $eventName): array
    {
        if (!$enrollmentLog->completed_at) {
            return [];
        }
        $productItem = $enrollmentLog->productItem;

        return [
            'item_id'   => $productItem->id,
            'item_type' => $productItem->getMorphClass(),
            'title'     => $productItem->title,
            'date'      => $enrollmentLog->completed_at,
        ];
    }
}
