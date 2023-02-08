<?php

namespace Modules\LMS\Enums;

enum ProductSupportType: string
{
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

    public static function persianList(): array
    {
        $persianList = [];
        foreach (self::cases() as $case) {
            $persianList[$case->value] = $case->toPersian();
        }

        return $persianList;
    }
}
