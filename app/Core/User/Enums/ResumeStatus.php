<?php

namespace App\Core\User\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ResumeStatus: int
{
    use EnumHasPersianListTrait;

    case OpenToWork = 1;
    case Hiring = 2;
    case Hired = 3;

    public function toPersian(): string
    {
        return match ($this) {
            self::OpenToWork => 'به دنبال موقعیت شغلی جدید',
            self::Hiring => 'در حال استخدام',
            self::Hired => 'مشغول به کار',
        };
    }
}
