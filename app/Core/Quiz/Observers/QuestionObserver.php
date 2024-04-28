<?php

namespace App\Core\Quiz\Observers;

use App\Core\Quiz\Entities\Question;

class QuestionObserver
{
    public function saved(Question $question)
    {
        $quiz = $question->quiz;
        $questionCount = $quiz->questions()->count();
        $quiz->max_point = $quiz->questions()->sum('max_point');
        $quiz->save();

        if ($quiz->entity_type === 'lms_product_items') {
            $quiz->entity->update(['payload' => [
                'question_count' => $questionCount,
                'quiz_duration' => $quiz->max_duration
            ]]);
        }
    }
}
