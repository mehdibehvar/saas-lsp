<?php

namespace App\Modules\Accounting\Enums;

enum CodingNodeBesOrBed: string
{
    case FROM = 'from';
    case TO = 'to';

    public function toPersian()
    {
        return match ($this) {
            self::FROM => 'بستانکار',
            self::TO => 'بدهکار',
        };
    }
}