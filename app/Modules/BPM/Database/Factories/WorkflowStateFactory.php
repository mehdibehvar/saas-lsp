<?php

namespace App\Modules\BPM\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Modules\BPM\Entities\Workflow\Workflow;
use App\Modules\BPM\Enums\WorkflowStatePositionStatusType;

class WorkflowStateFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = \App\Modules\BPM\Entities\Workflow\WorkflowState::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'workflow_id' => Workflow::inRandomOrder()->first()->id,
            'name_en' => $this->faker->name,
            'name_fa' => $this->faker->name,
            'color' => $this->faker->colorName,
            'icon' => $this->faker->name,
            'css_classes' => $this->faker->rgbaCssColor,
            'position_status' => WorkflowStatePositionStatusType::cases()[rand(0, 4)]->value,
            'is_active' => 1,
        ];
    }
}

