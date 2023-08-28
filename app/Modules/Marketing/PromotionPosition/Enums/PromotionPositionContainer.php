<?php

namespace App\Modules\Marketing\PromotionPosition\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum PromotionPositionContainer: string
{
    use EnumHasPersianListTrait;

    case App = 'app';
    case Website = 'website';

    public function toPersian()
    {
        return match ($this) {
            self::App => 'اپلیکیشن',
            self::Website => 'وبسایت',
        };
    }
}
