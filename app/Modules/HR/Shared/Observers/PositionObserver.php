<?php

namespace App\Modules\HR\Shared\Observers;

use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Jobs\UpdateUserPermissionJob;

class PositionObserver
{
    public function saved(Position $position): void
    {
        if ($position->isDirty(['roles'])) {
            $employees = Employee::with('user')->where('position_id', $position->id)->get();

            foreach ($employees as $employee) {
                UpdateUserPermissionJob::dispatch($employee);
            }
        }
    }
}