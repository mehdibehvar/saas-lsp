<?php

namespace App\Modules\Shop\Enums;


use App\Core\General\Contracts\EnumHasPersianListTrait;

enum OrderShipmentMethod: string
{
    use EnumHasPersianListTrait;

    case Sefareshi = 'sefareshi';
    case Pishtaz = 'pishtaz';
    case Tipax = 'tipax';
    case Peik = 'peik';
    case Insite = 'insite';

    public function toPersian()
    {
        return match ($this) {
            self::Sefareshi => 'پست سفارشی',
            self::Pishtaz => 'پست پیشتاز',
            self::Tipax => 'تیپاکس',
            self::Peik => 'پیک',
            self::Insite => 'در محل',
        };
    }

    public static function list(): array
    {
        $list = [];
        foreach (self::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
