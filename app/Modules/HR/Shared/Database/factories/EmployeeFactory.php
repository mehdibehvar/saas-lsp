<?php

namespace App\Modules\HR\Shared\Database\factories;

use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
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
        ];
    }

    public function withPosition(Position|string $position): Factory
    {
        if (is_string($position)) {
            $position = Position::query()
                ->where('name_en', '=', $position)
                ->first()
            ;
        }

        if (null === $position) {
            throw new \InvalidArgumentException("The position `{$position}` does not exist");
        }

        return $this->state(function ($attributes) use ($position) {
            return [
                'position_id' => $position->id
            ];
        });
    }

    public function active(): Factory
    {
        return $this->state(
            [
                'status' => EmployeeStatus::Hired,
                'ends_at' => null,
            ]
        );
    }
}
