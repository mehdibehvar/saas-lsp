<?php

namespace App\Modules\Accounting\Enums;

enum AccountType: string
{
    case Group = 'group';
    case Kol = 'kol';
    case Moein = 'moein';
    case Tafsili = 'tafsili';

    public function toPersian()
    {
        return match ($this) {
            self::Group => 'گروه',
            self::Kol => 'کل',
            self::Moein => 'معین',
            self::Tafsili => 'تفصیلی',
        };
    }

    public function getSubType()
    {
        return match ($this) {
            self::Group => self::Kol,
            self::Kol => self::Moein,
            self::Moein => self::Tafsili,
            self::Tafsili => null,
        };
    }

    public function isGroup()
    {
        return self::Group == $this;
    }

    public function isKol()
    {
        return self::Kol == $this;
    }

    public function isMoein()
    {
        return self::Moein == $this;
    }

    public function isTafsili()
    {
        return self::Tafsili == $this;
    }
}
