<?php

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductEstimatedTime: int
{
    use EnumHasPersianListTrait;

    case ADay = 1;
    case ThreeDay = 3;
    case AWeek = 7;
    case TwoWeek = 14;
    case OneMonth = 30;
    case TwoMonth = 60;
    case ThreeMonth = 90;
    case FourMonth = 120;
    case FiveMonth = 150;
    case SixMonth = 180;
    case SevenMonth = 211;
    case EightMonth = 242;
    case NineMonth = 273;
    case TenMonth = 304;
    case ElevenMonth = 335;
    case TwelveMonth = 365;

    public function toPersian(): string
    {
        return match ($this) {
            self::ADay => 'یک روز',
            self::ThreeDay => 'سه روز',
            self::AWeek => 'یک هفته',
            self::TwoWeek => 'دو هفته',
            self::OneMonth => '۱ ماه',
            self::TwoMonth => '۲ ماه',
            self::ThreeMonth => '۳ ماه',
            self::FourMonth => '۴ ماه',
            self::FiveMonth => '۵ ماه',
            self::SixMonth => '۶ ماه',
            self::SevenMonth => '۷ ماه',
            self::EightMonth => '۸ ماه',
            self::NineMonth => '۹ ماه',
            self::TenMonth => '۱۰ ماه',
            self::ElevenMonth => '۱۱ ماه',
            self::TwelveMonth => '۱۲ ماه',
        };
    }
}
