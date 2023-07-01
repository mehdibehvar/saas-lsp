<?php

namespace App\Modules\LMS\Assessment\Http\Controllers\Kata;

use App\Core\General\Contracts\Exceptions\BusinessException;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Assessment\DTOs\KataDTO;
use App\Modules\LMS\Assessment\Entities\Kata\AnswerSheet;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Http\Request;

class UserAnswerSheetController extends Controller
{
    public function welcome(Request $request, $kataId)
    {
        $productItem = ProductItem::findWithAllData($kataId);
        if (!$productItem) {
            return WebResponse::redirectBack();
        }

        $kata = new KataDTO($productItem->kataQuestion()->first());
        $attachments = $productItem->attachments()->get();

        return WebResponse::view('app.assessment.kata.welcomeTemp', compact('productItem', 'attachments', 'kata'));
    }

    public function answer(Request $request, $kataId)
    {
        try {
            $answerSheet = AnswerSheet::find($request->get('answer_id'));
            if (!$this->canUserSubmitAnswer($answerSheet, $kataId)) {
                return JsonResponse::unprocessableEntity('شما مجوز ارسال پاسخ برای این تمرین را ندارید');
            }

            $answer = strval($request->get('answer'));
            $repo = $request->get('repo');
            if (empty($answer)) {
                return JsonResponse::unprocessableEntity('متن پاسخ نمی تواند خالی باشد');
            }

            $answerSheet->answer($answer, $repo)->save();
            return JsonResponse::success('پاسخ با موفقیت ثبت شد');

        } catch (BusinessException $exception) {
            return JsonResponse::unprocessableEntity('امکان ارسال پاسخ برای تمرین وجود ندارد');
        }
    }

    private function canUserSubmitAnswer(?AnswerSheet $answerSheet, $kataId): bool
    {
        return !is_null($answerSheet) && $answerSheet->kata_question_id == $kataId && $answerSheet->user_id == UserService::userId();
    }
}
