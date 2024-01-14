<?php

namespace App\Modules\HR\Shared\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum EmployeeStatus: string
{
    use EnumHasPersianListTrait;

    case Test = 'test';
    case Hired = 'hired';
    case Exited = 'exited';

    public function toPersian()
    {
        return match($this) {
            self::Test => 'آزمایشی',
            self::Hired => 'استخدام شده',
            self::Exited => 'قطع همکاری',
        };
    }
}
