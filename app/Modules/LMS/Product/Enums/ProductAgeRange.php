<?php

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductAgeRange: string
{
    use EnumHasPersianListTrait;

    case All = 'all';
    case Kids = 'kids';
    case Adult = 'Adult';

    public function toPersian(): string
    {
        return match ($this) {
            self::All => 'همه',
            self::Kids => 'کودک و نوجوان',
            self::Adult => 'بزرگسالان',
        };
    }
}
