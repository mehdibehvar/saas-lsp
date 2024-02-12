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
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Builder;

class PositionBatch implements Batch
{
    public function findUserIds(array $ids): array
    {
        $positionTable = (new Position())->getTable();
        $employeeTable = (new Employee())->getTable();

        return Employee::active()
            ->select(['user_id'])
            ->join($positionTable, "{$positionTable}.id", '=', "{$employeeTable}.position_id")
            ->where(static function (Builder $query) use ($ids): void {
                $jsonPositionIds = json_encode($ids);
                $query->whereIn('position_id', $ids)
                    ->orWhereRaw("JSON_OVERLAPS(other_positions, '{$jsonPositionIds}')")
                ;
            })
            ->distinct()
            ->pluck('user_id')
            ->toArray()
        ;
    }
}
