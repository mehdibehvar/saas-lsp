<?php

namespace App\Modules\Accounting\Enums;

enum AccountType: string
{
    case Group = 'group';
    case Kol = 'kol';
    case Moein1= 'moein1';
    case Moein2 = 'moein2';

    public function is($type)
    {
        return $type == $this;
    }

    public function toPersian()
    {
        return match ($this) {
            self::Group => 'گروه',
            self::Kol => 'کل',
            self::Moein1 => 'معین سطح یک',
            self::Moein2 => 'معین سطح دو',
        };
    }

    public function getSubType()
    {
        return match ($this) {
            self::Group => self::Kol,
            self::Kol => self::Moein1,
            self::Moein1 => self::Moein2,
            self::Moein2 => null,
        };
    }
}
