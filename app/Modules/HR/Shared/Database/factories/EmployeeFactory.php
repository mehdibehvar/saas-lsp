<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\HR\Shared\Database\factories;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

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
            'user_id'       => User::factory(),
            'position_id'   => Position::factory(),
        ];
    }

    public function withPosition(Position|string $position): Factory
    {
        if (\is_string($position)) {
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
                'position_id' => $position->id,
            ];
        });
    }

    public function active(): Factory
    {
        return $this->state(
            [
                'status'  => EmployeeStatus::Hired,
                'ends_at' => null,
            ]
        );
    }
}
