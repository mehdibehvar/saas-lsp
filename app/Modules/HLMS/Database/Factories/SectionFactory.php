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
            'name_en' => $this->faker->realText(rand(50, 100)),
            'name_fa' => $fakerFa->realText(rand(50, 150)),
            'content' => $fakerFa->realText(rand(150, 250)),
            'video' => null,
            'is_active' => rand(0,1),
        ];
    }
}
