<?php

namespace App\Modules\Accounting\Enums;

enum AccountSide: string
{
    case Creditor = 'creditor';
    case Debtor = 'debtor';

    public function toPersian()
    {
        return match ($this) {
            self::Creditor => 'بستانکار',
            self::Debtor => 'بدهکار',
        };
    }
}
