<?php

namespace App\Modules\HR\Shared\Database\factories;

use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Modules\HR\Shared\Enums\EmployeeContractType;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        return [
            'full_name'     => $this->faker->name(),
            'salary'        => $this->faker->numberBetween(10000000, 500000000),
            'contract_type' => $this->faker->randomElement(EmployeeContractType::cases()),
            'status'        => $this->faker->randomElement(EmployeeStatus::cases()),
            'position_id'   => 0,
            'user_id'       => 0
        ];
    }
}
