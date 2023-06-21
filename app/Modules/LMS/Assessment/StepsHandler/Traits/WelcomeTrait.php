<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Traits;

use App\Modules\LMS\Assessment\DTOs\AssessmentDTO;
use App\Modules\LMS\Assessment\Entities\Certification\AssessmentStep;
use App\Modules\LMS\Assessment\Enums\CertificationAssessmentStepStatus;

trait WelcomeTrait
{
    public function welcome(AssessmentDTO $userAssessment): AssessmentDTO
    {
        if (is_null($userAssessment->lastAssessmentStep())) {
            $userAssessment = $this->createNextAssessmentStep($userAssessment);
        }

        if ($userAssessment->lastAssessmentStep()->isStepDone()) {
            $userAssessment = $this->createNextAssessmentStep($userAssessment);
        }

        if ($userAssessment->lastAssessmentStep()->status != CertificationAssessmentStepStatus::Welcome) {
            $userAssessment = $this->increaseTry($userAssessment);
        }

        $userAssessment->lastAssessmentStep()->changeStatusToWelcome();

        $userAssessment->assessment()->update([
            'current_step_id' => $userAssessment->lastAssessmentStep()->id,
        ]);

        return $userAssessment;
    }

    private function createNextAssessmentStep(AssessmentDTO $userAssessment): AssessmentDTO
    {
        //Inserting a new assessment step (assessment_steps table)
        $nextStep = $userAssessment->getNextStep();
        $assessmentStep = AssessmentStep::new($userAssessment->assessment(), $nextStep);
        $assessmentStep->save();

        //Updating the assessment's step (assessments table)
        $userAssessment->assessment()->step = $nextStep;
        $userAssessment->assessment()->save();

         return (new AssessmentDTO())->fromProduct($userAssessment->product()->slug);
    }

    private function increaseTry(AssessmentDTO $userAssessment): AssessmentDTO
    {
        $userAssessment->assessment()->update([
            'tries' => $userAssessment->assessment()->tries + 1,
        ]);

        $userAssessment->lastAssessmentStep()->update([
            'tries' => $userAssessment->lastAssessmentStep()->tries + 1
        ]);

        $userAssessment->lastAssessmentStep()->clearResultShowedAt()->save();
        return (new AssessmentDTO())->fromProduct($userAssessment->product()->slug);
    }
}
