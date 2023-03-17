<?php

namespace App\Modules\Transaction\Enums;

enum AccountGroups: int
{
    case INCOME = 1;
    case EXPENSE = 2;
    case ASSET = 3;
    case DEBT = 4;
    case EQUITY = 5;

    public function toPersian()
    {
        return match ($this) {
            self::INCOME => 'درآمدها',
            self::EXPENSE => 'هزینه‌ها',
            self::ASSET => 'دارایی‌ها',
            self::DEBT => 'بدهی‌ها',
            self::EQUITY => 'حقوق صاحبان سهم',
        };
    }
}
