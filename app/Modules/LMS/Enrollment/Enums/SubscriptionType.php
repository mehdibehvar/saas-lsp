<?php

namespace App\Modules\LMS\Enrollment\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum SubscriptionType: int
{
    use EnumHasPersianListTrait;

    case Free = 1;
    case Gift = 2;
    case Demo = 3;
    case Paid = 4;

    public function toPersian(): string
    {
        return match ($this) {
            self::Free => 'رایگان',
            self::Gift => 'هدیه',
            self::Demo => 'دمو',
            self::Paid => 'پولی',
        };
    }
}
