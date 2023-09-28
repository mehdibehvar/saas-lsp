<?php

namespace App\Modules\LMS\Assessment\Enums;

enum CertificationAssessmentStepStatus: int
{
    case Welcome = 1;
    case Action = 2;
    case Waiting = 3;
    case Result = 4;
}
