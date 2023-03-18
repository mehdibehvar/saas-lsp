<?php

namespace App\Modules\Accounting\Enums;

enum RecordType: string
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
