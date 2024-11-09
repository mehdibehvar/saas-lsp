<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\Quiz\Validators\UserParticipateQuizValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserParticipateQuizController
{
    public function store(Quiz $quiz, Request $request)
    {
        $validator = UserParticipateQuizValidator::validateOrFail($request->all());
        $answersheet = Answersheet::query()
            ->updateOrCreate([
                'quiz_id' => $quiz->id,
                'user_id' => Auth::id(),
            ], [
                'status' => AnswersheetStatus::Inprogress,
                'ends_at' => now(),
            ]);

        $answers = $validator->get('answers');
        $questions = $quiz->questions;

        /** @var Question $question */
        foreach ($questions as $question) {
            $userAnswer = $answers[$question->id] ?? null;
            if (!$userAnswer) {
                continue;
            }
            Answer::query()
                ->updateOrCreate([
                    'quiz_id' => $quiz->id,
                    'user_id' => $answersheet->user_id,
                    'answersheet_id' => $answersheet->id,
                    'question_id' => $question->id,
                ], [
                    'answer' => $userAnswer,
                    'status' => ($status = $this->getAnswerStatus($question, $userAnswer))->value,
                    'point' => AnswerStatus::Correct == $status ? $question->max_point : null,
                ]);
        }

        $questions->load([
            'answers' => function ($query) {
                $query->where('user_id', '=', Auth::id());
            }
        ]);
        $isUserParticipated = true;
        $html = WebResponse::viewRender(
            'modules.core.quiz.components.user-participate-form',
            compact('quiz', 'questions', 'isUserParticipated')
        );

        return JsonResponse::success('پاسخ شما با موفقیت ذخیره شد.', compact('html'));
    }

    private function getAnswerStatus(Question $question, $answer): AnswerStatus
    {
        if ($question->is_survey || $question->type->isLikert()) {
            return AnswerStatus::Survey;
        }

        if ($question->type->isMultiChoice()) {
            return $question->isAnswerCorrect($answer) ? AnswerStatus::Correct : AnswerStatus::Incorrect;
        }

        // need to be correction
        return AnswerStatus::Pending;
    }
}
