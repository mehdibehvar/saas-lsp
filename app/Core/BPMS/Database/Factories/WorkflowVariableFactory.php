<?php

namespace App\Core\BPMS\Database\Factories;

use App\Core\BPMS\Entities\WorkflowVariable;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkflowVariableFactory extends Factory
{
    protected $model = WorkflowVariable::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'workflow_id' => 0,
            'type' => $this->faker->randomElement(WorkflowVariablesType::cases())->value,
            'name_en' => $this->faker->realText(rand(25, 45)),
            'name_fa' => $fakerFa->realText(rand(25, 45)),
            'description' => $this->faker->realText(rand(250, 350)),
            'is_key' => $isKey = rand(0,1),
            'validation' => $isKey ? 'required' : 'nullable',
        ];
    }
}

