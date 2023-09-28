<?php

namespace App\Modules\LMS\Assessment\Services;

use App\Core\User\Entities\User;
use App\Modules\LMS\Assessment\DTOs\KataResultDTO;
use App\Modules\LMS\Assessment\Entities\Kata\AnswerSheet;
use App\Modules\LMS\Assessment\Enums\KataAnswerSheetStatus;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class KataService
{
    private $userAssessmentData;
    private $request;
    private $user;

    public function __construct($userAssessmentData, Request $request, $userId)
    {
        $this->userAssessmentData = $userAssessmentData;
        $this->request = $request;
        $this->user = User::find($userId);
    }

    public static function createAnswerSheet($certificationItem, $question, $user): AnswerSheet
    {
        $answerSheet = AnswerSheet::where('kata_id', $question->id)->where('user_id', $user->id)->first();
        if (!$answerSheet) {
            $answerSheet = AnswerSheet::create([
                'kata_id' => $question->id,
                'user_id' => $user->id,
                'answers' => '',
                'started_at' => Carbon::now(),
                'max_xp' => $question->getMaxXp(),
                'status' => KataAnswerSheetStatus::Pending,
            ]);
        }
        return $answerSheet;
    }

    public function answer()
    {
        $answerSheet = $this->findAnswerSheet();
        $answerSheet->answer([
            'questionNumber' => $this->request->request->get('questionId'),
            'answers' => $this->request->request->get('content'),
            'answered_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ], '')->save();

        return true;
    }

    public function getResult()
    {
        $answerSheet = $this->findAnswerSheet();

        $kataResultDTO = new KataResultDTO();
        $kataResultDTO->isSuccessful = !($answerSheet->status == 'failed');
        $kataResultDTO->message = $answerSheet->status != 'failed' ? 'تبریک، شما در این آزمون قبول شده اید' : 'متاسفانه شما در این آزمون قبول نشده اید';
        $kataResultDTO->subMessage = 'برای قبولی در آزمون باید ۷۰ درصد نمره آن را دریافت نمایید';
        $kataResultDTO->earnedXPs = $answerSheet->score ?? 0;
        $kataResultDTO->productSlug = $this->userAssessmentData->product()->slug ?? '';
        $kataResultDTO->answers = [];
        return $kataResultDTO;
    }

    public function findAnswerSheet(): ?AnswerSheet
    {
        return AnswerSheet::where('kata_id', $this->request->request->get('kataQuestionId'))
            ->where('user_id', $this->user->id)->first();
    }
}
