<?php

namespace Modules\LMS\Enums;

enum ProductAgeRange: string
{
    case All = 'all';
    case Kids = 'kids';
    case Adult = 'Adult';

    public function toPersian(): string
    {
        return match ($this) {
            self::All => 'همه',
            self::Kids => 'کودکان',
            self::Adult => 'بزرگسالان',
        };
    }

    public static function persianList(): array
    {
        $persianList = [];
        foreach (self::cases() as $case) {
            $persianList[$case->value] = $case->toPersian();
        }

        return $persianList;
    }
}
