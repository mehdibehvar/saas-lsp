<?php

namespace App\Modules\Accounting\Enums;

enum CodingNodeType: string
{
    case GROUP = 'group';
    case KOL = 'kol';
    case MOEIN1= 'moein1';
    case MOEIN2 = 'moein2';

    public function is($type)
    {
        return $type == $this;
    }

    public function toPersian()
    {
        return match ($this) {
            self::GROUP => 'گروه',
            self::KOL => 'کل',
            self::MOEIN1 => 'معین سطح یک',
            self::MOEIN2 => 'معین سطح دو',
        };
    }

    public function getSubType()
    {
        return match ($this) {
            self::GROUP => self::KOL,
            self::KOL => self::MOEIN1,
            self::MOEIN1 => self::MOEIN2,
            self::MOEIN2 => null,
        };
    }
}
