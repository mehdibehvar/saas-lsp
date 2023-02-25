<?php

namespace App\Modules\LMS\Assessment\StepsHandler\CertificationVerificationChain\WelcomeVerificationChain\Verifiers;

use App\Modules\LMS\Assessment\Entities\Certification\Assessment;
use App\Modules\LMS\Assessment\Entities\Certification\AssessmentStep;
use App\Modules\LMS\Assessment\StepsHandler\CertificationVerificationChain\WelcomeVerificationChain\Verifier;
use Carbon\Carbon;

class CheckIfLastAssessmentStepIsNotSuspended extends Verifier
{
    public function verify(Assessment $assessment, AssessmentStep $assessmentStep): bool
    {
        if ($assessmentStep->suspend_to->gt(Carbon::now())) {
            throw new \RuntimeException('لطفا تا شروع آزمون منتظر بمانید.');
        }
        return parent::verify($assessment, $assessmentStep);
    }
}
