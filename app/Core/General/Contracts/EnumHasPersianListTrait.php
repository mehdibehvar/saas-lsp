<?php

namespace App\Core\General\Contracts;

trait EnumHasPersianListTrait
{
    public static function persianList(): array
    {
        $persianList = [];
        foreach (self::cases() as $case) {
            $persianList[$case->value] = $case->toPersian();
        }

        return $persianList;
    }
}
