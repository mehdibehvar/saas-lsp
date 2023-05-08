<?php

namespace App\Core\Quiz\Database\Seeders;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Question;
use Illuminate\Database\Seeder;

class AnswerSeeder extends Seeder
{
    public function run()
    {
        $sheets = Answersheet::query()->take(rand(5, 8))->get(['id', 'user_id', 'quiz_id']);
        $questions = Question::query()->get(['id', 'quiz_id']);

        $sheets->each(
            fn(Answersheet $sheet) => $questions->where('quiz_id', '=', $sheet->quiz_id)->each(
                fn(Question $question) => Answer::factory()->create([
                    'quiz_id' => $sheet->quiz_id,
                    'user_id' => $sheet->user_id,
                    'answersheet_id' => $sheet->getKey(),
                    'question_id' => $question->getKey(),
                ])
            )
        );
    }
}
