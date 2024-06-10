<?php

namespace App\Core\BPMS\Database\Factories;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkflowFactory extends Factory
{
    protected $model = Workflow::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'type' => $this->faker->randomElement(WorkflowType::cases())->value,
            'name_en' => $this->faker->realText(rand(25, 45)),
            'name_fa' => $fakerFa->realText(rand(25, 45)),
            'max_duration' => rand(1, 9) * 60 * 60,
        ];
    }
}

