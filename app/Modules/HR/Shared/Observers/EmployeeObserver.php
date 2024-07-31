<?php

namespace App\Modules\HR\Shared\Observers;

use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Jobs\UpdateUserPermissionJob;

class EmployeeObserver
{
    public function saved(Employee $employee): void
    {
        if ($employee->isDirty(['position_id', 'other_positions'])) {
            UpdateUserPermissionJob::dispatch($employee);
        }
    }
}