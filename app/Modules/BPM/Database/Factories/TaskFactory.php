<?php

namespace App\Modules\BPM\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Modules\BPM\Entities\Workflow\Workflow;
use App\Modules\BPM\Entities\Workflow\WorkflowState;

class TaskFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = App\Modules\BPM\Entities\Task::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $entityType = ['product', 'support', 'hr'];
        return [
            'creator_id' => $this->faker->randomNumber(1, 100),
            'owner_id' => $this->faker->randomNumber(1, 100),
            'workflow_id' => Workflow::inRandomOrder()->first()->id,
            'workflow_state_id' => WorkflowState::inRandomOrder()->first()->id,
            'entity_type' => $entityType[rand(0, 2)],
            'entity_id' => $this->faker->randomNumber(1, 10),
            'full_name' => $this->faker->name,
            'mobile' => $this->faker->numberBetween(1111111111, 999999999999),
            'email' => $this->faker->email,
        ];
    }
}

