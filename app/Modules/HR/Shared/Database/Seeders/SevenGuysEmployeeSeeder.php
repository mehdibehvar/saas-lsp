<?php

namespace App\Modules\HR\Shared\Database\Seeders;

use App\Core\Access\Commands\InitRolesCommand;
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

        $god = $users->where('email', '=', 'god@loghman.solutions')->first();
        $platformOwnerPosition = Position::query()->where('name_en', 'platform_owner')->first();
        $managerPosition = Position::query()->where('name_en', 'manager')->first();

        Employee::query()->firstOrCreate(['user_id' => $god->id], [
            'full_name' => $god->real_name,
            'user_id' => $god->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $platformOwnerPosition->id,
        ]);

        $amirSalehi = $users->where('mobile', '=', '09392126508')->first();
        Employee::query()->firstOrCreate(['user_id' => $amirSalehi->id], [
            'full_name' => $amirSalehi->real_name,
            'user_id' => $amirSalehi->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $managerPosition->id,
        ]);

        $mehdiBehvar = $users->where('mobile', '=', '09927163352')->first();
        Employee::query()->firstOrCreate(['user_id' => $mehdiBehvar->id], [
            'full_name' => $mehdiBehvar->real_name,
            'user_id' => $mehdiBehvar->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $managerPosition->id,
        ]);


        $mohammadGazori = $users->where('mobile', '=', '09125029564')->first();
        Employee::query()->firstOrCreate(['user_id' => $mohammadGazori->id], [
            'full_name' => $mohammadGazori->real_name,
            'user_id' => $mohammadGazori->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $managerPosition->id,
        ]);

        $miladBoshagh = $users->where('mobile', '=', '09168167426')->first();
        Employee::query()->firstOrCreate(['user_id' => $miladBoshagh->id], [
            'full_name' => $miladBoshagh->real_name,
            'user_id' => $miladBoshagh->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $managerPosition->id,
        ]);

        $reza = $users->where('mobile', '=', '09391216509')->first();
        Employee::query()->firstOrCreate(['user_id' => $reza->id], [
            'full_name' => $reza->real_name,
            'user_id' => $reza->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $managerPosition->id,
        ]);

        $aliKhosravi = $users->where('mobile', '=', '09398561672')->first();
        Employee::query()->firstOrCreate(['user_id' => $aliKhosravi->id], [
            'full_name' => $aliKhosravi->real_name,
            'user_id' => $aliKhosravi->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $managerPosition->id,
        ]);

        User::updateUserRolesWhoHasThePosition($managerPosition, $managerPosition->roles);
    }
}
