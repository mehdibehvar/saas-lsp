<?php

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductSupportType: string
{
    use EnumHasPersianListTrait;

    case NoSupport = 'no-support';
    case Forum = 'forum';
    case Ticketing = 'ticketing';
    case TicketingAndForum = 'ticketing-and-forum';

    public function toPersian(): string
    {
        return match ($this) {
            self::NoSupport => 'بدون پشتیبانی',
            self::Forum => 'پرسش و پاسخ',
            self::Ticketing => 'تیکتینگ',
            self::TicketingAndForum => 'تیکتینگ و پرسش و پاسخ',
        };
    }
}
