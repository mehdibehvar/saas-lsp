<?php

namespace App\Core\Quiz\Database\Factories;

use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Enums\DifficultyLevel;
use App\Core\Quiz\Enums\QuizType;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizFactory extends Factory
{
    protected $model = Quiz::class;

    public function definition()
    {
        return [
            'created_by' => 0,
            'entity_type' => null,
            'entity_id' => 0,
            'max_duration' => rand(10, 30) * 60,
            'max_point' => rand(2,10) * 10,
            'is_wrapper' => rand(0,1),
            'is_active' => rand(0,1),
            'type' => $this->faker->randomElement(QuizType::cases())->value,
            'difficulty_level' => $this->faker->randomElement(DifficultyLevel::cases())->value,
        ];
    }
}
