<?php

namespace App\Modules\LMS\QC\Enums;

enum ReviewRate: int
{
    case DeeplyObjector = 1;
    case Objector = 2;
    case DeeplyDissatisfied = 3;
    case Dissatisfied = 4;
    case Neutral = 5;
    case AlmostSatisfied = 6;
    case Satisfied = 7;
    case Promoter = 8;

    public function toPersian(): string
    {
        return match ($this) {
            self::DeeplyObjector => 'ناجور شاکی',
            self::Objector => 'شاکی',
            self::DeeplyDissatisfied => 'خیلی ناراضی',
            self::Dissatisfied => 'ناراضی',
            self::Neutral => 'خنثی',
            self::AlmostSatisfied => 'نیمه راضی',
            self::Satisfied => 'راضی',
            self::Promoter => 'پروموتر',
        };
    }
}
