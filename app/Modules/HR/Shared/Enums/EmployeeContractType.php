<?php

namespace App\Modules\HR\Shared\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum EmployeeContractType: string
{
    use EnumHasPersianListTrait;

    case FullTime = 'full_time';
    case PartTime = 'part_time';
    case Freelancing = 'freelancing';

    public function toPersian()
    {
        return match ($this) {
            self::FullTime => 'تمام وقت',
            self::PartTime => 'پاره وقت',
            self::Freelancing => 'فریلنسی',
        };
    }
}
