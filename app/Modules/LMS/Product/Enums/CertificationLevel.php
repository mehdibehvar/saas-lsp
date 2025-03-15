<?php

namespace App\Modules\LMS\Product\Enums;

enum CertificationLevel: int
{
    case Attendance = 1;
    case Completion = 2;
    case Skill = 3;

    public function toPersian(): string
    {
        return match ($this) {
            self::Attendance => 'گواهی حضور',
            self::Completion => 'مدرک تکمیل دوره',
            self::Skill => 'مدرک تاییدیه مهارت',
        };
    }
}
