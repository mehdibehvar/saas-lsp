<?php

namespace App\Modules\Transaction\Enums;

enum AccountRecordStatus: string
{
    case TEMPORARY = 'temporary';
    case PERMANENT = 'permanent';

    public function toPersian()
    {
        return match ($this) {
            self::TEMPORARY => 'موقت',
            self::PERMANENT => 'دائمی',
        };
    }
}
