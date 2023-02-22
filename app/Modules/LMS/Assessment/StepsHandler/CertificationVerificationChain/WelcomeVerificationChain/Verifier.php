<?php

namespace App\Modules\LMS\Assessment\StepsHandler\CertificationVerificationChain\WelcomeVerificationChain;

use App\Modules\LMS\Assessment\Entities\Certification\Assessment;
use App\Modules\LMS\Assessment\Entities\Certification\AssessmentStep;

abstract class Verifier
{
    private $verifier;

    public function __construct(Verifier $verifier = null)
    {
        $this->verifier = $verifier;
    }

    public function verify(Assessment $assessment, AssessmentStep $assessmentStep): bool
    {
        if (is_null($this->verifier)) {
            return true;
        }
        return $this->verifier->verify($assessment, $assessmentStep);
    }
}
