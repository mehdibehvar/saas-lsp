<?php

namespace App\Core\BPMS\Database\Factories;

use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\WorkflowStatePosition;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkflowStateFactory extends Factory
{
    protected $model = WorkflowState::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'workflow_id' => 0,
            'name_en' => $this->faker->realText(rand(25, 45)),
            'name_fa' => $fakerFa->realText(rand(25, 45)),
            'payload' => ['color' => $this->faker->colorName, 'icon' => '', 'css_classes' => ''],
            'position' => $this->faker->randomElement(WorkflowStatePosition::cases())->value,
            'max_duration' => rand(10, 59) * 60,
            'is_active' => rand(0, 1),
            'order' => rand(0, 15),
            'docs' => $this->faker->realText(rand(250, 350)),
        ];
    }
}

