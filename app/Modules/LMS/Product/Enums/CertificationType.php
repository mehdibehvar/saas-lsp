<?php

namespace App\Modules\LMS\Product\Enums;

enum CertificationType: int
{
    case Excellent = 1;
    case Good = 2;
    case Average = 3;

    public function toPersian(): string
    {
        return match ($this) {
            self::Excellent => 'عالی',
            self::Good => 'خوب',
            self::Average => 'متوسط',
        };
    }

    public function toGrade(): string
    {
        return match ($this) {
            self::Excellent => 'A+',
            self::Good => 'B+',
            self::Average => 'C+',
        };
    }
}
