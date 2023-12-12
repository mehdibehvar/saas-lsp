<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Processors;

use App\Core\User\Facades\UserService;
use App\Modules\LMS\Assessment\DTOs\AssessmentDTO;
use App\Modules\LMS\Assessment\Entities\Certification\InterviewAnswerSheet;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\StepsDTOInterface;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\StepsInterface;
use App\Modules\LMS\Assessment\StepsHandler\DTOs\QuizStepDTO;
use App\Modules\LMS\Assessment\StepsHandler\Traits\Giftable;
use App\Modules\LMS\Assessment\StepsHandler\Traits\WelcomeTrait;
use Illuminate\Http\Request;

class InterviewStepsProcessor implements StepsInterface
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

        $productItemId = $this->userAssessmentDTO->assessment()->productItemAssessmentSteps()->get()[$this->userAssessmentDTO->assessmentSteps()->count() - 1]->id;
        if (!InterviewAnswerSheet::exists(UserService::userId(), $productItemId)) {
            $interviewAnswerSheet = InterviewAnswerSheet::new(UserService::userId(), $productItemId)->save();
            $interviewAnswerSheet = InterviewAnswerSheet::where('user_id', UserService::userId())->where('product_item_id', $productItemId)->orderBy('id', 'desc')->first();
            $this->userAssessmentDTO->lastAssessmentStep()->update([
                'item_type' => 'interview',
                'answer_sheet_id' => $interviewAnswerSheet->id,
            ]);
        }

        $quizStepDto = new QuizStepDTO();
        $quizStepDto->setUserAssessmentDTO($this->userAssessmentDTO);
        $quizStepDto->setViewAddress('app.assessment.certification.interview');
        $quizStepDto->setTitle(sprintf('مرحله %s: مصاحبه فنی', $this->currentStep));
        $quizStepDto->setStepInPersian(sprintf('مرحله %s', $this->currentStep));
        return $quizStepDto;
    }

    public function requiresAjaxCommunication(): bool
    {
        return false;
    }
}
