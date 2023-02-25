<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Statuses\AssessmentStepStatuses\Statuses;

use App\Modules\LMS\Assessment\Enums\CertificationAssessmentStepStatus;
use App\Modules\LMS\Assessment\Exceptions\Business\StepHandlerApplicationException;
use App\Modules\LMS\Assessment\StepsHandler\Statuses\AssessmentStepStatuses\AssessmentStatus;

class WelcomeStatus extends AssessmentStatus
{
    public function welcome()
    {
        if ($this->assessmentStep->status != 0 and $this->assessmentStep->status != CertificationAssessmentStepStatus::from('WELCOME')->value) {
            throw StepHandlerApplicationException::canNotChangeStatusToWelcome();
        }
    }

    public function action()
    {
        $this->assessmentStep->transitionTo(new ActionStatus());
    }

    public function waiting()
    {
        throw StepHandlerApplicationException::userMustFinishCurrentStep();
    }

    public function result()
    {
        throw StepHandlerApplicationException::userMustWaitForTheCurrentStepResult();
    }
}
