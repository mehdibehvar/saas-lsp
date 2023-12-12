<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Processors;

use App\Core\User\Facades\UserService;
use App\Modules\LMS\Assessment\DTOs\AssessmentDTO;
use App\Modules\LMS\Assessment\DTOs\KataDTO;
use App\Modules\LMS\Assessment\Enums\CertificationAssessmentStepStatus;
use App\Modules\LMS\Assessment\Enums\KataAnswerSheetStatus;
use App\Modules\LMS\Assessment\Services\KataService;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\HasActionInterface;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\HasAnswerInterface;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\HasResultInterface;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\HasWaitingInterface;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\StepsDTOInterface;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\StepsInterface;
use App\Modules\LMS\Assessment\StepsHandler\DTOs\KataStepDTO;
use App\Modules\LMS\Assessment\StepsHandler\Traits\Giftable;
use App\Modules\LMS\Assessment\StepsHandler\Traits\WelcomeTrait;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KataStepsProcessor implements StepsInterface, HasActionInterface, HasWaitingInterface, HasResultInterface, HasAnswerInterface
{
    use WelcomeTrait;
    use Giftable;

    /** @var Request $request */
    private $request;

    /** @var AssessmentDTO $userAssessmentDTO */
    private $userAssessmentDTO;

    /** @var int $currentStep */
    private $currentStep;

    /** @var int $currentStepStatus */
    private $currentStepStatus;

    private $certificationItem;

    public function __construct(Request $request, AssessmentDTO $userAssessmentDTO, $certificationItem = null)
    {
        $this->request = $request;
        $this->currentStep = $request->request->get('step');
        $this->currentStepStatus = $request->request->get('status');
        $this->userAssessmentDTO = $userAssessmentDTO;
        $this->certificationItem = $certificationItem;
    }

    public function getStatusWelcomeData(): StepsDTOInterface
    {
        $this->userAssessmentDTO = $this->welcome($this->userAssessmentDTO);

        $kataStepDTO = new KataStepDTO();
        $kataStepDTO->setUserAssessmentDTO($this->userAssessmentDTO);
        $kataStepDTO->setViewAddress('app.assessment.certification.welcome');
        $kataStepDTO->setTitle(sprintf('مرحله %s: آزمون کاتا', $this->currentStep));
        $kataStepDTO->setStepInPersian(sprintf('مرحله %s', $this->currentStep));

        return $kataStepDTO;
    }

    public function getStatusActionData(): StepsDTOInterface
    {
        $kataProductItem = ProductItem::where('parent_id', $this->certificationItem->id)->where('type', ProductItemType::Kata)->get();
        $currentKataQuestion = $kataProductItem[$this->userAssessmentDTO->assessmentSteps()->where('item_type', 'kata')->count()]->kataQuestion;
        $answerSheet = KataService::createAnswerSheet($this->certificationItem, $currentKataQuestion, UserService::user());

        $assessmentSteps = $this->userAssessmentDTO->assessmentSteps()
            ->where('item_type', 'kata')
            ->where('status', CertificationAssessmentStepStatus::Result);

        $kataQuestion = new KataDTO($currentKataQuestion);

        $this->userAssessmentDTO->lastAssessmentStep()->update([
            'item_id' => $kataQuestion->getQuestionId(),
            'item_type' => 'kata',
            'answer_sheet_id' => $answerSheet->id,
        ]);

        $kataStepDTO = new KataStepDTO();
        $kataStepDTO->setViewAddress('app.assessment.certification.kata');
        $kataStepDTO->setAnswerSheet($answerSheet);
        $kataStepDTO->setKataDTO($kataQuestion);
        $kataStepDTO->setUserAssessmentDTO($this->userAssessmentDTO);

        return $kataStepDTO;
    }

    public function getStatusWaitingData(): StepsDTOInterface
    {
        $kataProductItem = ProductItem::where('parent_id', $this->certificationItem->id)->where('type', ProductItemType::Kata)->get();
        $currentKataQuestion = $kataProductItem[$this->userAssessmentDTO->assessmentSteps()->where('item_type', 'kata')->count() - 1]->kataQuestion;
        $answerSheet = KataService::createAnswerSheet($this->certificationItem, $currentKataQuestion, UserService::user());
        if(is_null($answerSheet->finished_at)){
            $answerSheet->finished_at = Carbon::now();
            $answerSheet->status = KataAnswerSheetStatus::CorrectionPending;
            $answerSheet->save();
        }
        $kataStepDTO = new KataStepDTO();
        $kataStepDTO->setViewAddress('app.assessment.certification.waiting');
        $kataStepDTO->setUserAssessmentDTO($this->userAssessmentDTO);
        return $kataStepDTO;
    }

    public function getStatusResultData(): StepsDTOInterface
    {
        $kataService = new KataService($this->userAssessmentDTO, $this->request, UserService::userId());

        $kataStepDTO = new KataStepDTO();
        $kataStepDTO->setViewAddress('app.assessment.certification.result');
        $kataStepDTO->setResultDTO($kataService->getResult());
        $kataStepDTO->setUserAssessmentDTO($this->userAssessmentDTO);

        $this->userAssessmentDTO->lastAssessmentStep()->update([
            'xp' => $kataService->getResult()->getEarnedXPs(),
        ]);

        $this->userAssessmentDTO->assessment()->update([
            'xp' => $this->userAssessmentDTO->assessment()->assessmentSteps()->sum('xp'),
        ]);

        if ($kataStepDTO->getResultDTO()->isSuccessful()) {
            $this->presentGifts();
        }

        return $kataStepDTO;
    }

    public function answer(): bool
    {
        $kataService = new KataService($this->userAssessmentDTO, $this->request, UserService::userId());
        return $kataService->answer();
    }

    public function requiresAjaxCommunication(): bool
    {
        return true;
    }
}
