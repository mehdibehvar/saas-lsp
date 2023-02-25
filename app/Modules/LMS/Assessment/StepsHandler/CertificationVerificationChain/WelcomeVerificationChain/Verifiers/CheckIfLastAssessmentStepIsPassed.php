<?php

namespace App\Modules\LMS\Assessment\StepsHandler\CertificationVerificationChain\WelcomeVerificationChain\Verifiers;

use App\Modules\LMS\Assessment\Entities\Certification\Assessment;
use App\Modules\LMS\Assessment\Entities\Certification\AssessmentStep;
use App\Modules\LMS\Assessment\StepsHandler\CertificationVerificationChain\WelcomeVerificationChain\Verifier;

class CheckIfLastAssessmentStepIsPassed extends Verifier
{
    public function verify(Assessment $assessment, AssessmentStep $assessmentStep): bool
    {
        if (
            $assessmentStep->step != $assessment->step and
            !$assessmentStep->passed) {
            throw new \RuntimeException('آزمون قبلی را باید پاس کنید');
        }
        return parent::verify($assessment,$assessmentStep);
    }
}
