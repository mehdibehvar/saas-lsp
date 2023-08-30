<?php

namespace App\Modules\Marketing\PromotionPosition\Enums;


use App\Core\General\Contracts\EnumHasPersianListTrait;

enum PromotionPositionBannerType: string
{
    use EnumHasPersianListTrait;

    case Html = 'html';
    case Image = 'image';

    public function toPersian()
    {
        return match ($this) {
            self::Html => 'کد HTML',
            self::Image => 'تصویر',
        };
    }
}
