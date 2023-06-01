<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Quiz\Entities\Answer;
use Illuminate\Http\Request;

class AnswerController
{
    public function update(Answer $answer, Request $request)
    {
        $answers = $request->get('answers');
        $question = $answer->question;
        if (!isset($answers[$question->id])) {
            return JsonResponse::forbidden('درخواست شما نامعتبر است.');
        }

        $userAnswer = $answers[$question->id];
        $answer->answer = $userAnswer;
        $answer->save();

        return JsonResponse::success('پاسخ مورد نظر بروزرسانی شد.');
    }

    public function delete(Answer $answer)
    {
        $answer->delete();

        return JsonResponse::success('پاسخ مورد نظر با موفقیت حذف شد.');
    }
}
