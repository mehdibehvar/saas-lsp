<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Statuses\AssessmentStepStatuses\Statuses;


use App\Modules\LMS\Assessment\Enums\CertificationAssessmentStepStatus;
use App\Modules\LMS\Assessment\Exceptions\Business\StepHandlerApplicationException;
use App\Modules\LMS\Assessment\StepsHandler\Statuses\AssessmentStepStatuses\AssessmentStatus;

class WaitingStatus extends AssessmentStatus
{
    public function welcome()
    {
        throw StepHandlerApplicationException::userMustWaitForTheCurrentStepResult();
    }

    public function action()
    {
        throw StepHandlerApplicationException::userMustWaitForTheCurrentStepResult();
    }

    public function waiting()
    {
        if($this->assessmentStep->status != CertificationAssessmentStepStatus::from('WAITING')->value)
        {
            throw StepHandlerApplicationException::userMustWaitForTheCurrentStepResult();
        }
    }

    public function result()
    {
        $this->assessmentStep->transitionTo(new ResultStatus());
    }
}
