<?php

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductStreamService: int
{
    use EnumHasPersianListTrait;

    case OriginalVideo = 10;
    case Kavimo = 20;
    case Arvan = 30;

    public function toPersian(): string
    {
        return match ($this) {
            self::OriginalVideo => 'ویدیو خام در هاست دانلود',
            self::Kavimo => 'کاویمو',
            self::Arvan => 'ابر آروان',
        };
    }
}
