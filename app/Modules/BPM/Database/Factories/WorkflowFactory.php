<?php

namespace App\Modules\BPM\Database\Factories;

use App\Modules\BPM\Entities\Workflow\Workflow;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkflowFactory extends Factory
{
    protected $model = Workflow::class;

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
        ];
    }
}

