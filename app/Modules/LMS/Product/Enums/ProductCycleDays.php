<?php

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductCycleDays: int
{
    use EnumHasPersianListTrait;

    case Once = 0;
    case EveryOneMonth = 30;
    case EveryTwoMonth = 60;
    case EveryThreeMonth = 90;
    case OnceAYear = 365;

    public function toPersian(): string
    {
        return match ($this) {
            self::Once => 'یکباره',
            self::EveryOneMonth => 'هر ۱ ماه',
            self::EveryTwoMonth => 'هر ۲ ماه',
            self::EveryThreeMonth => 'هر ۳ ماه',
            self::OnceAYear => 'هر سال یکبار',
        };
    }
}
