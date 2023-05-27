<?php

namespace App\Core\Quiz\Database\Seeders;

use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Enums\QuestionType;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run()
    {
        $quizzes = Quiz::query()->where('entity_type', '!=', 'Section')->pluck('is_wrapper', 'id');
        $quizzes->each(function ($isWrapper, $quizId) {
            $data['quiz_id'] = $quizId;
            if ($isWrapper) {
                $data['difficulty_level'] = null;
                $data['media'] = null;
                $data['group'] = null;
                $data['type'] = QuestionType::MultiChoice->value;
            }
            Question::factory()
                ->count(rand(3, 6))
                ->create($data);
        });
    }
}
