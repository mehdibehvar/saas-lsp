<?php

namespace App\Modules\LMS\Assessment\Enums;

enum CertificationInterviewAnswerSheetStatus: int
{
    case Pending = 0;
    case Passed = 1;
    case Rejected = 2;
}
