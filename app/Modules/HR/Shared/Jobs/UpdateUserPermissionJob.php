<?php

namespace App\Modules\HR\Shared\Jobs;

use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Services\EmployeeService;
use Illuminate\Foundation\Bus\Dispatchable;

class UpdateUserPermissionJob
{
    use Dispatchable;

    /**
     * Create a new job instance.
     */
    public function __construct(private readonly Employee $employee)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $employee = $this->employee;

        $employeeService = new EmployeeService($employee->user);
        $employeeService->assignPermissions($employee->position_id, $employee->other_positions ?? []);
    }
}
