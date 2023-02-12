<?php

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductAccessType: int
{
    use EnumHasPersianListTrait;

    case Subscriber = 1;
    case Private = 2;
    case Organization = 3;
    case Interview = 4;

    public function toPersian(): string
    {
        return match ($this) {
            self::Subscriber => 'خریداران محصول',
            self::Private => 'خصوصی',
            self::Organization => 'درون سازمانی',
            self::Interview => 'قبول شدگان مصاحبه',
        };
    }
}
