<?php

namespace App\Modules\HLMS\Database\Factories;

use App\Modules\HLMS\Entities\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModuleFactory extends Factory
{
    protected $model = Module::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'created_by' => 0,
            'course_id' => 0,
            'name_en' => $this->faker->realText(rand(50, 100)),
            'name_fa' => $fakerFa->realText(rand(50, 150)),
            'description' => $fakerFa->realText(rand(150, 250)),
            'order' => rand(1,5),
            'is_active' => rand(0,1),
            'payload' => [],
        ];
    }
}
