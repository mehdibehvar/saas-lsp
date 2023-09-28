<?php

namespace App\Modules\LMS\Assessment\Enums;

enum KataAnswerSheetStatus: int
{
    case Pending = 1;
    case CorrectionPending = 2;
    case Failed = 3;
    case Passed = 4;
}
