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
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'entity_type'            => (new Product())->getMorphClass(),
            'entity_id'              => Product::factory(),
            'created_by'             => User::factory(),
            'owner_id'               => User::factory(),
            'user_id'                => User::factory(),
            'workflow_id'            => Workflow::factory(),
            'state_id'               => WorkflowState::factory(),
            'mobile'                 => $fakerFa->mobileNumber(),
            'email'                 => $this->faker->email,
            'full_name'              => $fakerFa->name,
            'current_state_position' => $this->faker->randomElement(StatePosition::cases())->value,
            'priority'               => $this->faker->randomElement(TaskPriority::cases())->value,
        ];
    }

    public function withMiddleStatePosition(): Factory
    {
        return $this->state(
            fn (array $attributes) => [
                'current_state_position' => StatePosition::Middle,
                'state_id'               => WorkflowState::factory()->withMiddleStatePosition(),
            ]
        );
    }
}
