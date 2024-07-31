<?php

namespace App\Modules\HR\Shared\Console;

use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Jobs\UpdateUserPermissionJob;
use Illuminate\Console\Command;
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

                UpdateUserPermissionJob::dispatch($employee);
            }
        });
    }
}
