<?php

namespace App\Modules\Shop\Enums;


use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductStatus: string
{
    use EnumHasPersianListTrait;

    case Draft = 'draft';
    case OnSale = 'onsale';
    case Hide = 'hide';

    public function toPersian()
    {
        return match ($this) {
            self::Draft => 'پیش نویس',
            self::OnSale => 'در حال فروش',
            self::Hide => 'مخفی',
        };
    }

    public static function persianListWithLabelValues(): array
    {
        $persianList = [];
        foreach (self::cases() as $case) {
            $persianList[] = [
                'value' => $case->value,
                'label' => $case->toPersian()
            ];
        }

        return $persianList;
    }
}
