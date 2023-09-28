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
    case EveryFourMonth = 120;
    case EveryFifthMonth = 150;
    case EverySixthMonth = 180;
    case EverySeventhMonth = 211;
    case EveryEighthMonth = 242;
    case EveryNinthMonth = 273;
    case EveryTenthMonth = 304;
    case EveryEleventhMonth = 335;
    case OnceAYear = 365;

    public function toPersian(): string
    {
        return match ($this) {
            self::Once => 'یکباره',
            self::EveryOneMonth => 'هر ۱ ماه',
            self::EveryTwoMonth => 'هر ۲ ماه',
            self::EveryThreeMonth => 'هر ۳ ماه',
            self::EveryFourMonth => 'هر ۴ ماه',
            self::EveryFifthMonth => 'هر ۵ ماه',
            self::EverySixthMonth => 'هر ۶ ماه',
            self::EverySeventhMonth => 'هر ۷ ماه',
            self::EveryEighthMonth => 'هر ۸ ماه',
            self::EveryNinthMonth => 'هر ۹ ماه',
            self::EveryTenthMonth => 'هر ۱۰ ماه',
            self::EveryEleventhMonth => 'هر ۱۱ ماه',
            self::OnceAYear => 'هر سال یکبار',
        };
    }
}
