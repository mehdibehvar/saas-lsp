<?php

namespace App\Modules\Accounting\Enums;

enum AccountRecordType: string
{
    case INCOME = 'income';
    case EXPENSE = 'expense';

    public function toPersian()
    {
        return match ($this) {
            self::INCOME => 'درآمد',
            self::EXPENSE => 'هزینه',
        };
    }
}
