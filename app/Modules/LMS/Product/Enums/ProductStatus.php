<?php

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductStatus: int
{
    use EnumHasPersianListTrait;

    case InProgress = 10;
    case Holding = 20;
    case Completed = 30;
    case Archived = 40;
    case Private = 50;

    public function toPersian(): string
    {
        return match ($this) {
            self::InProgress => 'در حال آماده سازی',
            self::Holding => 'در حال برگزاری',
            self::Completed => 'تکمیل شده',
            self::Archived => 'آرشیو شده',
            self::Private => 'خصوصی',
        };
    }
}
