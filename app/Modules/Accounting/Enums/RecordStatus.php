<?php

namespace App\Modules\Accounting\Enums;

enum RecordStatus: string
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
