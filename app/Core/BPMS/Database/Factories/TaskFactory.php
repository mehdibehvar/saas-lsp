<?php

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
            'mobile' => $fakerFa->mobileNumber(),
            'full_name' => $fakerFa->name,
            'current_state_position' => $this->faker->randomElement(StatePosition::cases())->value,
            'priority' => $this->faker->randomElement(TaskPriority::cases())->value,
        ];
    }
}
