<?php

namespace App\Modules\LMS\Assessment\Http\Controllers\Quiz;

use Illuminate\Support\Facades\Auth;

class UserAnswerSheetController
{
    public function answer(Request $request)
    {
        $quizId = $request->get('quiz_id');
        $questionId = $request->get('question_id');
        $selectedOptionsIds = $request->get('selectedOptionsIds');
        /**
         * @var $answerSheet AnswerSheet
         */
        $answerSheet = AnswerSheet::query()->where('quiz_id', $quizId)->where('user_id', Auth::user()->id)->where('status', AnswerSheetStatus::PENDING())->firstOrFail();
        $answerSheet->answer($questionId, $selectedOptionsIds);
        $answerSheet->save();
        $nextQuestion = $answerSheet->nextUnansweredQuestion();
        if (is_null($nextQuestion)){
            return 'تموم شد';
        }
        return $nextQuestion;
    }
}
