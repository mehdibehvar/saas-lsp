<?php

namespace App\Core\Notify\Services\InstantNotify;

enum TimingType: string
{
    case Now = 'now';

    case SpecialDate = 'special_date';

    public function isNow(): bool
    {
        return $this === self::Now;
    }

    public function isSpecialDate(): bool
    {
        return $this === self::SpecialDate;
    }
}
