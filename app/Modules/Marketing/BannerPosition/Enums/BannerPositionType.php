<?php

namespace App\Modules\Marketing\BannerPosition\Enums;


use App\Core\General\Contracts\EnumHasPersianListTrait;

enum BannerPositionType: string
{
    use EnumHasPersianListTrait;

    case Image = 'image';
    case Html = 'html';

    public function toPersian(): string
    {
        return match ($this) {
            self::Image => 'تصویری',
            self::Html => 'HTML',
        };
    }
}
