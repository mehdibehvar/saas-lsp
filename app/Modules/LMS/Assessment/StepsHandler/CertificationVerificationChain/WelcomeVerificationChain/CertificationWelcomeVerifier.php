<?php

namespace App\Modules\LMS\Assessment\StepsHandler\CertificationVerificationChain\WelcomeVerificationChain;

use App\Modules\LMS\Assessment\Entities\Certification\Assessment;
use App\Modules\LMS\Assessment\Entities\Certification\AssessmentStep;
use App\Modules\LMS\Assessment\StepsHandler\CertificationVerificationChain\WelcomeVerificationChain\Verifiers\CheckIfLastAssessmentStepIsPassed;
use App\Modules\LMS\Assessment\StepsHandler\CertificationVerificationChain\WelcomeVerificationChain\Verifiers\CheckIfLastAssessmentStepStatusIsResult;

class CertificationWelcomeVerifier
{
    public function verify(Assessment $assessment, AssessmentStep $assessmentStep): bool
    {
        return $this->buildChain()->verify($assessment, $assessmentStep);
    }

    private function buildChain()
    {
        $checkIfLastAssessmentStepStatusIsResult = new CheckIfLastAssessmentStepStatusIsResult();
        return new CheckIfLastAssessmentStepIsPassed($checkIfLastAssessmentStepStatusIsResult);
    }
}
