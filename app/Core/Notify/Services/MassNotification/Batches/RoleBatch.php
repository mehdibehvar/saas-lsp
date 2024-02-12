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

namespace App\Core\Notify\Services\MassNotification\Batches;

use App\Core\Notify\Services\MassNotification\Contracts\Batch;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;

class RoleBatch implements Batch
{
    public function findUserIds(array $ids): array
    {
        return User::query()
            ->select(['id'])
            ->whereHas('employee', static function (Builder $query) use ($ids): void {
                $query->whereHas('position', static function (Builder $query) use ($ids): void {
                    $jsonPositionIds = json_encode($ids);
                    $query->whereRaw("JSON_OVERLAPS(roles, '{$jsonPositionIds}')");
                });
            })
            ->distinct()
            ->pluck('id')
            ->toArray()
        ;
    }
}
