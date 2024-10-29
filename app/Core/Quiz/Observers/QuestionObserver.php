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

        // TODO remove this when client switch to v3
        $questionCount = $quiz->questions()->count();
        if ($quiz->entity_type === 'lms_product_items') {
            $quiz->entity->update(['payload' => [
                'question_count' => $questionCount,
                'quiz_duration' => $quiz->max_duration
            ]]);
        }
    }
}
