<?php

namespace App\Modules\HR\Shared\Jobs;

use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Services\EmployeeService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateUserPermissionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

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
        $user = $employee->user;
        $employeeDTO = new EmployeeDTO();
        $employeeDTO->setFullName($employee->full_name);
        $employeeDTO->setMobile($user->mobile ?? '');
        $employeeDTO->setGender($user->gender ?? '');
        $employeeDTO->setAddress($employee->infos['address'] ?? '');
        $employeeDTO->setTeamId($employee->team_id);
        $employeeDTO->setPositionId($employee->position_id);
        $employeeDTO->setOtherPositions($employee->other_positions ?? []);
        $employeeDTO->setContractType($employee->contract_type?->value);
        $employeeDTO->setSupervisorEmployeeId($employee->supervisor_employee_id);
        $employeeDTO->setDescription($employee->description);
        $employeeDTO->setSalary($employee->salary);
        $employeeDTO->setStartsAt($employee->starts_at ? Carbon::parse($employee->starts_at) : Carbon::parse($employee->created_at));
        $employeeDTO->setEndsAt($employee->ends_at ? Carbon::parse($employee->ends_at) : null);
        $employeeDTO->setStatus($employee->status?->value);

        $employeeService = new EmployeeService($user, $employeeDTO);
        $employeeService->save();
    }
}
