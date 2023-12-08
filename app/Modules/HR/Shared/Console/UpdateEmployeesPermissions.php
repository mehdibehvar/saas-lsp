<?php

namespace App\Modules\HR\Shared\Console;

use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Services\EmployeeService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Request;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class UpdateEmployeesPermissions extends Command
{
    protected $signature = 'employees:update-permission';

    protected $description = 'Update all employees\' permissions';

    public function handle()
    {
        $this->info("Started updating employees' positions\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $EmployeesCount = Employee::count();
        $progressBar->start($EmployeesCount);
        $this->updatePermissions($progressBar);

        $this->info("\n");
        $this->info("All employee's permission updated");
    }

    public function updatePermissions(&$progressBar)
    {
        Employee::query()->with(['user'])->orderBy('id')->chunk(100, function ($employees) use ($progressBar) {
            foreach ($employees as $employee) {
                $progressBar->advance();

                $mainPosition = Position::find($employee->position_id);
                $mainPositionRoles = $mainPosition ? $mainPosition->roles : [];

                $otherPositions = Position::findMany($employee->other_positions);
                $otherPositionsRoles = $otherPositions ? $otherPositions->pluck('roles')->toArray() : [];

                // Filter out null values from $otherPositionsRoles
                $otherPositionsRoles = array_filter($otherPositionsRoles, function ($value) {
                    return $value !== null;
                });

                $employeeService = new EmployeeService($employee->user, EmployeeDTO::fromRequest(Request::capture()));
                if (!empty($mainPositionRoles) && empty($otherPositionsRoles)) {
                    $employeeService->assignPermissions($mainPositionRoles);
                } elseif (empty($mainPositionRoles) && empty($otherPositionsRoles)) {
                    continue;
                } elseif (!empty($mainPositionRoles) && !empty($otherPositionsRoles)) {
                    $employeeService->assignPermissions(array_merge($mainPositionRoles, ...$otherPositionsRoles));
                }
            }
        });
    }
}
