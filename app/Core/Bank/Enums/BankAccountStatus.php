<?php

namespace App\Core\Bank\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum BankAccountStatus: int
{
    use EnumHasPersianListTrait;

    case Draft = 0;
    case Verified = 1;
    case Banned = 2;

    public function toPersian()
    {
        return match ($this) {
            self::Draft => 'پیش نویس',
            self::Verified => 'تایید شده',
            self::Banned => 'مسدود شده',
        };
    }
}

