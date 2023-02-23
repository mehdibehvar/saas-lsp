<?php

namespace App\Modules\LMS\Assessment\Enums;

enum QuizAnswerSheetStatus: string
{
    case Pending = 'Pending';
    case Failed = 'Failed';
    case Passed = 'Passed';
}
