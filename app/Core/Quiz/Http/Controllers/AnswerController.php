<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\Quiz\Http\Filters\AnswerFilter;
use App\Core\Quiz\Validators\AnswerValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnswerController
{
    public function list(Request $request)
    {
        $answers = (new AnswerFilter())
            ->quizType($request->quiz_type)
            ->accessMine(Auth::user())
            ->with(['quiz.entity.product', 'user', 'question'])
            ->paginate();

            return WebResponse::view(
                'modules.core.quiz.answer.list',
                compact('answers')
            );
    }

    public function correction(Answer $answer, Request $request)
    {
        $validator = AnswerValidator::validateOrFail($request->all());
        $data = $validator->only(['point', 'corrected_answer']);
        $question = $answer->question;

        if (!$question) {
            return JsonResponse::forbidden('درخواست شما نامعتبر است.');
        }

        $point = $data['point'];

        $earnPercent = $point > 0 ? ($point * 100) / $question->max_point : 0;

        if ($earnPercent >= Answer::MIN_PERCENT_CORRECT) {
            $status = AnswerStatus::Correct;
        } elseif ($earnPercent >= Answer::MIN_PERCENT_SEMI_CORRECT) {
            $status = AnswerStatus::SemiCorrect;
        } else {
            $status = AnswerStatus::Incorrect;
        }

        $answer->corrected_answer = $data['corrected_answer'] ?? null;
        $answer->status = $status;
        $answer->point = $data['point'];
        $answer->save();

        return JsonResponse::success('پاسخ مورد نظر بروزرسانی شد.');
    }

    public function delete(Answer $answer)
    {
        $answer->delete();

        return JsonResponse::success('پاسخ مورد نظر با موفقیت حذف شد.');
    }
}
