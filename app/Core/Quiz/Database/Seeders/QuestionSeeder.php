<?php

namespace App\Core\Quiz\Database\Seeders;

use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run()
    {
        $quizzes = Quiz::query()->pluck('is_wrapper', 'id');
        $quizzes->each(function ($isWrapper, $quizId) {
            $data['quiz_id'] = $quizId;
            if ($isWrapper) {
                $data['difficulty_level'] = null;
                $data['media'] = null;
                $data['group'] = null;
            }
            Question::factory()->count(rand(3, 6))->create($data);
        });
    }
}
