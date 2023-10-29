<?php

namespace App\Modules\HR\Shared\Utilities;

use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Collection;

class EmployeeUtility
{
    public static function getPositions(Employee $employee): Collection
    {
        $positionId = $employee->position_id;
        $otherPositionsIds = $employee->other_positions ?? [];
        $allPositions = array_merge([$positionId], $otherPositionsIds);
        return Position::query()->findMany($allPositions);
    }
}
