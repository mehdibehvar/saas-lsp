<?php

namespace App\Modules\HR\Shared\Database\Seeders;

use App\Core\Access\Commands\InitRolesCommand;
use App\Core\Access\Entities\Role;
use App\Core\Access\Enums\RoleLevel;
use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Seeder;

class SevenGuysEmployeeSeeder extends Seeder
{
    public function run()
    {
        (new InitRolesCommand())->runInline();
        $users = SevenGuysSeeder::getAllUsers();

        $position = Position::query()->updateOrCreate(['name_en' => 'manager'], [
            'name_fa' => 'مدیر عامل',
            'is_hiring' => 0,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        $god = $users->where('mobile', '=', '09129619077')->first();
        $position = Position::query()->updateOrCreate(['name_en' => 'platform_owner'], [
            'name_fa' => 'مالک پلتفرم',
            'name_en' => 'platform_owner',
            'is_hiring' => 0,
            'hidden' => true,
            'meta' => '{"min_salary": 10000, "max_salary": 10000}',
            'roles' => Role::where('level', RoleLevel::Manager)->get()->pluck('id')->toArray(),
        ]);

        Employee::firstOrCreate(['user_id' => $god->id], [
            'full_name' => $god->real_name,
            'user_id' => $god->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $position->id,
        ]);

        $amirSalehi = $users->where('mobile', '=', '09392126508')->first();
        Employee::query()->firstOrCreate(['user_id' => $amirSalehi->id], [
            'full_name' => $amirSalehi->real_name,
            'user_id' => $amirSalehi->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $position->id,
//            'infos' => '{"mobile":"09392126508"}',
        ]);

        $mohammadGazori = $users->where('mobile', '=', '09125029564')->first();
        Employee::query()->firstOrCreate(['user_id' => $mohammadGazori->id], [
            'full_name' => $mohammadGazori->real_name,
            'user_id' => $mohammadGazori->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $position->id,
//            'infos' => '{"mobile":"09125029564"}',
        ]);

        $miladBoshagh = $users->where('mobile', '=', '09168167426')->first();
        Employee::query()->firstOrCreate(['user_id' => $miladBoshagh->id], [
            'full_name' => $miladBoshagh->real_name,
            'user_id' => $miladBoshagh->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $position->id,
        ]);

        $reza = $users->where('mobile', '=', '09391216509')->first();
        Employee::query()->firstOrCreate(['user_id' => $reza->id], [
            'full_name' => $reza->real_name,
            'user_id' => $reza->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $position->id,
        ]);

        $aliKhosravi = $users->where('mobile', '=', '09398561672')->first();
        Employee::query()->firstOrCreate(['user_id' => $aliKhosravi->id], [
            'full_name' => $aliKhosravi->real_name,
            'user_id' => $aliKhosravi->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $position->id,
        ]);

        User::updateUserRolesWhoHasThePosition($position, $position->roles);
    }
}
