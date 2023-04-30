<?php

namespace App\Modules\HLMS\Database\Factories;

use App\Modules\HLMS\Entities\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

class SectionFactory extends Factory
{
    protected $model = Section::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'created_by' => 0,
            'lesson_id' => 0,
            'exam_id' => null,
            'order' => rand(1,5),
            'name_en' => $this->faker->realText(rand(20, 40)),
            'name_fa' => $fakerFa->realText(rand(35, 50)),
            'content' => $fakerFa->realText(rand(500, 750)),
            'video' => null,
            'is_active' => 1,
        ];
    }
}
