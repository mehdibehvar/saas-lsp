<?php

namespace App\Core\BPMS\Shared\Database\Factories;

use BPM\Shared\Entities\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition()
    {
        $entityType = ['product', 'support', 'hr'];
        return [
            'creator_id' => 0,
            'owner_id' => 0,
            'workflow_id' => 0,
            'workflow_state_id' => 0,
            'entity_type' => $entityType[rand(0, 2)],
            'entity_id' => $this->faker->randomNumber(1, 10),
            'full_name' => $this->faker->name,
            'mobile' => $this->faker->numberBetween(1111111111, 999999999999),
            'email' => $this->faker->email,
        ];
    }
}

