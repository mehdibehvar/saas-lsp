<?php

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductSupportType: string
{
    use EnumHasPersianListTrait;

    case NoSupport = 'no-support';
    case Ticketing = 'ticketing';

    public function toPersian(): string
    {
        return match ($this) {
            self::NoSupport => 'بدون پشتیبانی',
            self::Ticketing => 'پشتیبانی در سیستم تیکتینگ',
        };
    }
}
