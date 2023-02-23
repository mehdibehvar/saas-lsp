<?php

namespace App\Modules\LMS\Assessment\StepsHandler\Statuses\AssessmentStepStatuses;


use App\Modules\LMS\Assessment\Entities\Certification\AssessmentStep;

abstract class AssessmentStatus
{
    /** @var AssessmentStep $assessmentStep */
    protected $assessmentStep;

    public function setAssessmentStep(AssessmentStep $assessmentStep)
    {
        $this->assessmentStep = $assessmentStep;
    }

    abstract public function welcome();

    abstract public function action();

    abstract public function waiting();

    abstract public function result();
}
