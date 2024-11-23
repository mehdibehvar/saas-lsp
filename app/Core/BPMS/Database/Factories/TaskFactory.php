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

namespace App\Core\BPMS\Database\Factories;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\TaskPriority;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'mobile'                 => $fakerFa->mobileNumber(),
            'full_name'              => $fakerFa->name,
            'current_state_position' => $this->faker->randomElement(StatePosition::cases())->value,
            'priority'               => $this->faker->randomElement(TaskPriority::cases())->value,
        ];
    }
}
