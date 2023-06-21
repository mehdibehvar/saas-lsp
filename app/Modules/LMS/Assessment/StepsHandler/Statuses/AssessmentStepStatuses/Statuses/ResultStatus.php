<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Statuses\AssessmentStepStatuses\Statuses;

use App\Modules\LMS\Assessment\Enums\CertificationAssessmentStepStatus;
use App\Modules\LMS\Assessment\Exceptions\Business\StepHandlerApplicationException;
use App\Modules\LMS\Assessment\StepsHandler\Statuses\AssessmentStepStatuses\AssessmentStatus;
use Carbon\Carbon;

class ResultStatus extends AssessmentStatus
{
    public function welcome()
    {
        if ($this->assessmentStep->suspend_to->lt(Carbon::now())) {
            $this->assessmentStep->transitionTo(new WelcomeStatus());
        } else {
            throw StepHandlerApplicationException::userMustWaitTillAssessmentStarts();
        }
    }

    public function action()
    {
        throw StepHandlerApplicationException::assessmentIsFinished();
    }

    public function waiting()
    {
        throw StepHandlerApplicationException::assessmentResultHasShown();
    }

    public function result()
    {
        if ($this->assessmentStep->status != CertificationAssessmentStepStatus::from('RESULT')->value) {
            throw StepHandlerApplicationException::assessmentResultHasShown();
        }
    }
}
