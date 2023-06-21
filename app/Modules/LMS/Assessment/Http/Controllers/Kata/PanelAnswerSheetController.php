<?php

namespace App\Modules\LMS\Assessment\Http\Controllers\Kata;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Assessment\Entities\Kata\AnswerSheet;
use Illuminate\Http\Request;

class PanelAnswerSheetController extends Controller
{
    public function list(Request $request)
    {
        return WebResponse::view('app.assessment.kata.answersheet-list');
    }

    public function single(Request $request)
    {
        return WebResponse::view('app.assessment.kata.answersheet-single');
    }

    public function score(Request $request)
    {
        $answerSheet = AnswerSheet::query()->findOrFail($request->get('answer_id'));
        $answerSheet->score(
            UserService::user(),
            intval($request->get('score')),
            strval($request->get('score_note'))
        )->save();

        return JsonResponse::success("با موفقیت انجام شد");
    }
}
