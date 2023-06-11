<?php

namespace App\Core\Quiz\Database\Factories;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Enums\AnswerStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnswerFactory extends Factory
{
    protected $model = Answer::class;

    public function definition()
    {
        return [
            'user_id' => 0,
            'quiz_id' => 0,
            'answersheet_id' => 0,
            'question_id' => 0,
            'point' => rand(1, 10) * 10,
            'answer' => [],
            'status' => $this->faker->randomElement(AnswerStatus::cases()),
        ];
    }
}
