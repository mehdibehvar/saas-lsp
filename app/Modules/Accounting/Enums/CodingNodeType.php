<?php

namespace App\Modules\Accounting\Enums;

enum CodingNodeType: string
{
    case GROUP = 'group';
    case KOL = 'kol';
    case MOEIN1= 'moein1';
    case MOEIN2 = 'moein2';

    public function toPersian()
    {
        return match ($this) {
            self::GROUP => 'گروه',
            self::KOL => 'کل',
            self::MOEIN1 => 'معین سطح یک',
            self::MOEIN2 => 'معین سطح دو',
        };
    }
}
