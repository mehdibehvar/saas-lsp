<?php

namespace App\Core\Quiz\Observers;

use App\Core\Quiz\Entities\Question;

class QuestionObserver
{
    public function saved(Question $question)
    {
        $quiz = $question->quiz;
        $quiz->max_point = $quiz->questions()->sum('max_point');
        $quiz->save();
    }
}
