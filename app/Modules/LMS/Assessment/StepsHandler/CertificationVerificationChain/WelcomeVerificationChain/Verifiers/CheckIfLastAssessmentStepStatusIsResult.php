<?php

namespace App\Modules\LMS\Assessment\StepsHandler\CertificationVerificationChain\WelcomeVerificationChain\Verifiers;

use App\Modules\LMS\Assessment\Entities\Certification\Assessment;
use App\Modules\LMS\Assessment\Entities\Certification\AssessmentStep;
use App\Modules\LMS\Assessment\Enums\CertificationAssessmentStepStatus;
use App\Modules\LMS\Assessment\StepsHandler\CertificationVerificationChain\WelcomeVerificationChain\Verifier;

class CheckIfLastAssessmentStepStatusIsResult extends Verifier
{
    public function verify(Assessment $assessment, AssessmentStep $assessmentStep): bool
    {
        if (
            $assessmentStep->step != $assessment->step and
            $assessmentStep->status != CertificationAssessmentStepStatus::from('RESULT')->value) {
            throw new \RuntimeException('آزمون آخر شما هنور به پایان نرسید است.');
        }

        return parent::verify($assessment, $assessmentStep);
    }
}
