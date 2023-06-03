<?php

namespace App\Core\Persona\Database\Seeders;

use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Enums\QuestionType;
use App\Core\Quiz\Enums\QuizType;
use App\Core\User\Entities\User;
use Illuminate\Database\Seeder;

class PersonaQuizSeeder extends Seeder
{
    public function run()
    {
        $quiz = Quiz::factory()->create([
            'created_by' => User::query()->inRandomOrder()->first()->getKey(),
            'type' => QuizType::MultiChoice,
            'entity_type' => 'Persona',
            'entity_id' => null,
            'is_wrapper' => true,
            'is_active' => true,
        ]);

        Question::factory()
            ->count(rand(3, 6))
            ->create([
                'quiz_id' => $quiz->id,
                'answer_description' => null,
                'max_point' => 0,
                'is_survey' => 1,
                'difficulty_level' => null,
                'media' => null,
                'group' => null,
                'type' => QuestionType::MultiChoice->value,
            ]);
    }
}
