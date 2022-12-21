<?php

namespace Modules\BPM\Database\Factories;

use Carbon\Carbon;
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
        $nameFa = ['فروش', 'مرخصی', 'مارکتینگ', 'محتوا'];
        $nameEn = ['sale', 'work-off', 'marketing', 'content'];
        $type = ['sale', 'process', 'work', 'automation', 'general'];
        $selectedItem = rand(0, 3);

        return [
            'type' => $type[$selectedItem],
            'name_fa' => $nameFa[$selectedItem],
            'name_en' => $nameEn[$selectedItem],
            'created_by' => $this->faker->numberBetween(1, 10),
            'deadline' => Carbon::now()->addHours(rand(1,24))->second
        ];
    }
}

