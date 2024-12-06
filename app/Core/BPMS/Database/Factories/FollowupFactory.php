<?php

namespace App\Core\BPMS\Database\Factories;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use Illuminate\Database\Eloquent\Factories\Factory;

class FollowupFactory extends Factory
{
    protected $model = Followup::class;

    public function definition()
    {
        return [
            'type' => $this->faker->randomElement(FollowupType::cases())->value,
            'task_id' => Task::factory()->create()->id,
        ];
    }
}

