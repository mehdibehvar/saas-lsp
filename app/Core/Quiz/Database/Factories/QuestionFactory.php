<?php

namespace App\Core\Quiz\Database\Factories;

use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Enums\DifficultyLevel;
use App\Core\Quiz\Enums\QuestionType;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionFactory extends Factory
{
    protected $model = Question::class;

    public function definition()
    {
        $faker_fa = \Faker\Factory::create('fa_IR');

        return [
            'quiz_id' => 0,
            'group' => null,
            'question' => $faker_fa->realText(rand(150, 350)),
            'media' => $this->faker->imageUrl(),
            'answer_description' => $faker_fa->realText(rand(50, 200)),
            'max_point' => rand(1,10),
            'is_active' => rand(0,1),
            'type' => $type = $this->faker->randomElement(QuestionType::cases())->value,
            'difficulty_level' => $this->faker->randomElement(DifficultyLevel::cases())->value,
            'payload' => $type == QuestionType::MultiChoice->value ? [
                'options' => [
                    1 => ['text' => $faker_fa->realText(rand(25, 45))],
                    2 => ['text' => $faker_fa->realText(rand(25, 45))],
                    3 => ['text' => $faker_fa->realText(rand(25, 45))],
                    4 => ['text' => $faker_fa->realText(rand(25, 45))],
                ]
            ] : null,
        ];
    }
}
