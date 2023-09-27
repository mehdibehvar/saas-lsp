<?php

namespace App\Modules\LMS\Enrollment\Enums;

enum EnrollmentLogType: string
{
    case Visited = 'visited';
    case Played = 'played';
    case Completed = 'completed';
}
