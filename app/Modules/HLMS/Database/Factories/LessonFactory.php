<?php

namespace App\Modules\HLMS\Database\Factories;

use App\Modules\HLMS\Entities\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'created_by' => 0,
            'module_id' => 0,
            'name_en' => $this->faker->realText(rand(20, 40)),
            'name_fa' => $fakerFa->realText(rand(35, 50)),
            'description' => $fakerFa->realText(rand(150, 200)),
            'order' => rand(1, 5),
            'is_active' => rand(0, 1),
            'is_published' => rand(0, 1),
        ];
    }
}
