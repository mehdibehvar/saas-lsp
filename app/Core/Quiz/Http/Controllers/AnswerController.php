<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Events\AnswerCorrected;
use App\Core\Quiz\Http\Filters\AnswerFilter;
use App\Core\Quiz\Validators\AnswerValidator;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;

class AnswerController
{
    public function list(Request $request)
    {
        $answers = (new AnswerFilter())
            ->quizType($request->quiz_type)
            ->accessMine(UserService::user())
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
        $data = $validator->only(['answers', 'point', 'corrected_answer']);
        $question = $answer->question;

        if (!$question) {
            return JsonResponse::forbidden('درخواست شما نامعتبر است.');
        }

//        $answer->answer = $data['answers'][$question->id];
        $answer->corrected_answer = $data['corrected_answer'] ? [$data['corrected_answer']] : null;
        $answer->setStatusAfterCorrection($data['point'] ?? null);
        $answer->point = $data['point'] ?? ($answer->status->isCorrect() ? $question->max_point : null);
        $answer->save();

        event(new AnswerCorrected($answer, UserService::user()));

        return JsonResponse::success('پاسخ مورد نظر بروزرسانی شد.');
    }

    public function delete(Answer $answer)
    {
        $answer->delete();

        return JsonResponse::success('پاسخ مورد نظر با موفقیت حذف شد.');
    }
}
