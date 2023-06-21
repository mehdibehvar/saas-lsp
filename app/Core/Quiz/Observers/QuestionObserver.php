<?php

namespace App\Core\Quiz\Observers;

use App\Core\Quiz\Entities\Question;

class QuestionObserver
{
    public function saved(Question $question)
    {
        $this->updateQuizMaxPoint($question);
    }

    public function created(Question $question)
    {
        $this->updateQuizMaxPoint($question);
    }

    public function updated(Question $question)
    {
        $this->updateQuizMaxPoint($question);
    }

    public function updateQuizMaxPoint(Question $question): void
    {
        $question->quiz->max_point = $question->quiz->questions()->sum('max_point');
        $question->quiz->save();
    }
}
