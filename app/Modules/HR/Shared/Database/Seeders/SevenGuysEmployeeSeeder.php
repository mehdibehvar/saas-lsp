<?php

namespace App\Modules\HR\Shared\Database\Seeders;

use App\Core\Access\Entities\Role;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\DTOs\EmployeeContractType;
use App\Modules\HR\Shared\DTOs\EmployeeStatus;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Seeder;

class SevenGuysEmployeeSeeder extends Seeder
{
    public function run()
    {
        $position = Position::create([
            'name_fa' => 'مدیر عامل',
            'name_en' => 'manager',
            'is_hiring' => 0,
            'meta' => '{}',
            'roles' => Role::all()->pluck('id')->toArray(),
        ]);

        $loghmanAvand = User::findByMobile('09171490166');
        Employee::firstOrCreate(['user_id' => $loghmanAvand->id], [
            'full_name' => $loghmanAvand->real_name,
            'user_id' => $loghmanAvand->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $position->id,
        ]);

        $amirSalehi = User::findByMobile('09392126508');
        Employee::firstOrCreate(['user_id' => $amirSalehi->id], [
            'full_name' => $amirSalehi->real_name,
            'user_id' => $amirSalehi->id,
            'salary' => 1000000,
            'contract_type' => EmployeeContractType::FullTime->value,
            'status' => EmployeeStatus::Hired->value,
            'position_id' => $position->id,
        ]);
    }
}
