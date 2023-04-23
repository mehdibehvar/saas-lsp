<?php

namespace App\Modules\BPM\Database\Factories;

use App\Modules\BPM\Entities\Workflow\WorkflowState;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Modules\BPM\Entities\Workflow\Workflow;
use App\Modules\BPM\Enums\WorkflowStatePositionStatusType;

class WorkflowStateFactory extends Factory
{
    protected $model = WorkflowState::class;

    public function definition()
    {
        return [
            'workflow_id' => Workflow::inRandomOrder()->first()->id,
            'name_en' => $this->faker->name,
            'name_fa' => $this->faker->name,
            'color' => $this->faker->colorName,
            'icon' => $this->faker->name,
            'css_classes' => $this->faker->rgbaCssColor,
            'position_status' => $this->faker->randomElement(WorkflowStatePositionStatusType::cases())->value,
            'is_active' => 1,
        ];
    }
}

