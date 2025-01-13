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
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkflowStateFactory extends Factory
{
    protected $model = WorkflowState::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'workflow_id' => Workflow::factory(),
            'name_en'     => $this->faker->realText(random_int(25, 45)),
            'name_fa'     => $fakerFa->realText(random_int(25, 45)),
            'payload'     => [
                'color' => $this->faker->colorName,
            ],
            'position'     => $this->faker->randomElement(StatePosition::cases())->value,
            'max_duration' => random_int(1, 9) * 60 * 60,
            'is_active'    => random_int(0, 1),
            'order'        => random_int(0, 15),
            'docs'         => $this->faker->realText(random_int(250, 350)),
        ];
    }

    public function withFailedPosition(): Factory
    {
        return $this->state(
            fn (array $attributes) => [
                'position' => StatePosition::FinalFailed,
            ]
        );
    }

    public function withMiddleStatePosition(): Factory
    {
        return $this->state(
            fn (array $attributes) => [
                'position' => StatePosition::Middle,
            ]
        );
    }
}
