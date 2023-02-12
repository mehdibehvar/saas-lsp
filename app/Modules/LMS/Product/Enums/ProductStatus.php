<?php

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductStatus: int
{
    use EnumHasPersianListTrait;
    case Draft = 1;
    case Presale = 2;
    case InProgress = 3;
    case Completed = 4;
    case Archived = 6;

    public function toPersian(): string
    {
        return match ($this) {
            self::Draft => 'پیش نویس',
            self::Presale => 'قبل فروش',
            self::InProgress => 'در حال آماده سازی',
            self::Completed => 'تکمیل شده',
            self::Archived => 'آرشیو شده',
        };
    }
}
