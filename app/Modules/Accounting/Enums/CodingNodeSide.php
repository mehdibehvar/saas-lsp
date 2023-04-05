<?php

namespace App\Modules\Accounting\Enums;

enum CodingNodeSide: string
{
    case CREDITOR = 'creditor';
    case DEBTOR = 'debtor';

    public function toPersian()
    {
        return match ($this) {
            self::CREDITOR => 'بستانکار',
            self::DEBTOR => 'بدهکار',
        };
    }
}
