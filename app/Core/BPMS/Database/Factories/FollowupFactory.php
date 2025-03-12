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

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use Illuminate\Database\Eloquent\Factories\Factory;

class FollowupFactory extends Factory
{
    protected $model = Followup::class;

    public function definition()
    {
        return [
            'type' => $this->faker->randomElement(FollowupType::cases())->value,
            'task_id' => Task::factory(),
            'current_state_id' => WorkflowState::factory(),
            'channel' => $this->faker->randomElement(FollowupChannel::cases())->value,
        ];
    }
}
