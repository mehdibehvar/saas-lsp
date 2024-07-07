<?php

namespace App\Core\Access\Database\Seeders;

ini_set('memory_limit', '-1');

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Services\EmployeeService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class UpdateUserPermissionsSeeder extends Seeder
{
    public function run()
    {
        $positions = Position::all();

        $positions->each(function ($position) {
            if ($position->updated_at && $position->updated_at->gt(Carbon::now()->subDays(2))){
                $users = User::findByPosition([$position->id]);
                $users?->each(function ($user) use ($position) {
                    $employee = $user->employee;
                    $employee->allPositions()?->each(function ($userPosition) use ($user) {
                        $employeeService = new EmployeeService($user, new EmployeeDTO());
                        $employeeService->assignPermissions($userPosition?->roles ?? []);
                    });
                });
            }
        });
    }
}
