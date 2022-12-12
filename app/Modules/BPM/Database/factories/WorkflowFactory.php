<?php

namespace Modules\BPM\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class WorkflowFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = \Modules\BPM\Entities\Workflow\Workflow::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name_fa' => '',
        ];
    }
}

