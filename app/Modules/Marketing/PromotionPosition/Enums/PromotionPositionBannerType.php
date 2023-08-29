<?php

namespace App\Modules\Marketing\PromotionPosition\Enums;


use App\Core\General\Contracts\EnumHasPersianListTrait;

enum PromotionPositionBannerType: string
{
    use EnumHasPersianListTrait;

    case Image = 'image';
    case Html = 'html';

    public function toPersian()
    {
        return match ($this) {
            self::Image => 'تصویری',
            self::Html => 'HTML',
        };
    }
}
