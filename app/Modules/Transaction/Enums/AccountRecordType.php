<?php

namespace App\Modules\Transaction\Enums;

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
