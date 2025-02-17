<?php

namespace App\Modules\Marketing\PromotionPosition\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum BannerPositionContainer: string
{
    use EnumHasPersianListTrait;

    case Website = 'website';
    case App = 'app';

    public function toPersian()
    {
        return match ($this) {
            self::Website => 'وبسایت',
            self::App => 'اپلیکیشن',
        };
    }
}
