<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Http\Filters\AnswerFilter;
use App\Core\Quiz\Services\AnswerService;
use App\Core\Quiz\Validators\AnswerValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnswerController
{
    public function __construct(private AnswerService $answerService)
    {
    }

    public function list(Request $request)
    {
        $answers = (new AnswerFilter())
            ->quizType($request->quiz_type)
            ->accessMine(Auth::user())
            ->with(['quiz.productItem.product', 'user', 'question'])
            ->paginate();

            return WebResponse::view(
                'modules.core.quiz.answer.list',
                compact('answers')
            );
    }

    public function correction(Answer $answer, Request $request)
    {
        AnswerValidator::validateOrFail($request->all());

        if (!$answer->question) {
            return JsonResponse::forbidden('درخواست شما نامعتبر است.');
        }

        $this->answerService->correction($answer, $request->point, $request->corrected_answer);

        return JsonResponse::success('پاسخ مورد نظر بروزرسانی شد.');
    }

    public function delete(Answer $answer)
    {
        $answer->delete();

        return JsonResponse::success('پاسخ مورد نظر با موفقیت حذف شد.');
    }
}
