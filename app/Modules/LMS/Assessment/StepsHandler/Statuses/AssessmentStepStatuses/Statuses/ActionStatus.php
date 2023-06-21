<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Statuses\AssessmentStepStatuses\Statuses;

use App\Modules\LMS\Assessment\Enums\CertificationAssessmentStepStatus;
use App\Modules\LMS\Assessment\Exceptions\Business\StepHandlerApplicationException;
use App\Modules\LMS\Assessment\StepsHandler\Statuses\AssessmentStepStatuses\AssessmentStatus;

class ActionStatus extends AssessmentStatus
{
    public function welcome()
    {
        throw StepHandlerApplicationException::testIsStarted();
    }

    public function action()
    {
        if ($this->assessmentStep->status != CertificationAssessmentStepStatus::from('ACTION')->value) {
            throw StepHandlerApplicationException::userCanNotStartTheTestAgain();
        }
    }

    public function waiting()
    {
        $this->assessmentStep->transitionTo(new WaitingStatus());
    }

    public function result()
    {
        throw StepHandlerApplicationException::userMustWaitForTheCurrentStepResult();
    }
}
