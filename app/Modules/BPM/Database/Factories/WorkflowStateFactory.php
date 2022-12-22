<?php

namespace Modules\BPM\Database\Factories;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Enums\WorkflowStatePositionStatusType;

class WorkflowStateFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = \Modules\BPM\Entities\Workflow\WorkflowState::class;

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
            'deadline' => Carbon::now()->addHours(rand(1,24))->second
        ];
    }
}

