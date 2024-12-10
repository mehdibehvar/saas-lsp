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

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkflowFactory extends Factory
{
    protected $model = Workflow::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'created_by'       => User::factory(),
            'workflow_manager' => User::factory(),
            'type'             => $this->faker->randomElement(WorkflowType::cases())->value,
            'name_en'          => $this->faker->slug(),
            'name_fa'          => $fakerFa->realText(random_int(25, 45)),
            'max_duration'     => random_int(1, 9) * 60 * 60,
            'welcome_message'  => $this->faker->realText(random_int(25, 45)),
        ];
    }
}
