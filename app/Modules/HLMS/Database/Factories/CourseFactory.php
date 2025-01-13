<?php

namespace App\Modules\HLMS\Database\Factories;

use App\Core\User\Entities\User;
use App\Modules\HLMS\Enums\CourseStatus;
use App\Modules\HLMS\Entities\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [
            'created_by' => User::factory()->create()->id,
            'slug' => $this->faker->unique()->slug,
            'name_en' => $this->faker->realText(rand(20, 40)),
            'name_fa' => $fakerFa->realText(rand(35, 50)),
            'description' => $fakerFa->realText(rand(150, 250)),
            'teachers' => [1, 2, 3],
            'price' => $this->faker->numberBetween(100000, 99999999),
            'status' => $this->faker->randomElement(array_column(CourseStatus::cases(), 'value')),
            'is_sequential' => rand(0, 1),
        ];
    }
}
