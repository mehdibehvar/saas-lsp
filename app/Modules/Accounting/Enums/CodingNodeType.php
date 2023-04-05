<?php

namespace App\Modules\Accounting\Enums;

enum CodingNodeType: string
{
    case GROUP = 'group';
    case KOL = 'kol';
    case MOEIN1= 'moein1';
    case MOEIN2 = 'moein2';
    case MOEIN3 = 'moein3';

    public function toPersian()
    {
        return match ($this) {
            self::GROUP => 'گروه',
            self::KOL => 'کل',
            self::MOEIN1 => 'معین یک',
            self::MOEIN2 => 'معین دو',
            self::MOEIN3 => 'معین سه',
        };
    }
}