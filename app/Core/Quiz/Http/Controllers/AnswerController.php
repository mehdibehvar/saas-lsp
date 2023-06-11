<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\Quiz\Enums\QuestionType;
use App\Core\Quiz\Events\AnswerCorrected;
use App\Core\Quiz\Validators\AnswerValidator;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;

class AnswerController
{
    public function correcting(Answer $answer, Request $request)
    {
        $validator = AnswerValidator::validateOrFail($request->all());
        $data = $validator->only(['answers', 'point', 'corrected_answer']);
        $question = $answer->question;

        if (!$question || !isset($data['answers'][$question->id])) {
            return JsonResponse::forbidden('درخواست شما نامعتبر است.');
        }

        $answer->answer = $data['answers'][$question->id];
        $answer->corrected_answer = $data['corrected_answer'] ?? null;
        $answer->point = $data['point'] ?? null;
        if (isset($data['point']) && in_array($question->type, [QuestionType::Descriptive, QuestionType::File, QuestionType::Repository])) {
            $answer->status = $this->getStatus($question->max_point, $data['point']);
        }
        if ($question->type == QuestionType::MultiChoice) {
            $answer->status = Answer::answerIsCorrect($question, $answer->answer) ?
                AnswerStatus::Correct : AnswerStatus::Incorrect;
        }
        $answer->save();

        event(new AnswerCorrected(UserService::user(), $answer));

        return JsonResponse::success('پاسخ مورد نظر بروزرسانی شد.');
    }

    private function getStatus($maxPoint, $point)
    {
        $s = ($point * 100) / $maxPoint;

        if ($s >= 80) {
            return AnswerStatus::Correct;
        }

        if ($s >= 40) {
            return AnswerStatus::SemiCorrect;
        }

        return AnswerStatus::Incorrect;
    }

    public function delete(Answer $answer)
    {
        $answer->delete();

        return JsonResponse::success('پاسخ مورد نظر با موفقیت حذف شد.');
    }
}
