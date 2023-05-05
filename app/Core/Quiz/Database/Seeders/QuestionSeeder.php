<?php

namespace App\Core\Quiz\Database\Seeders;

use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run()
    {
        $quizzes = Quiz::query()->pluck('id');
        $quizzes->each(
            fn($quizId) => Question::factory()->count(rand(3, 6))->create(['quiz_id' => $quizId])
        );
    }
}
