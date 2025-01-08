<?php

namespace App\Core\Notify\Enums;

enum NotificationType: string
{
    case Custom = 'custom';

    case Mass = 'mass';

    case EventBase = 'event_base';

    case Support = 'support';
    case Followup = 'followup';

    public function toPersian(): string
    {
        return match ($this) {
            self::Custom => 'سفارشی',
            self::Mass => 'جمعی',
            self::EventBase => 'براساس رویداد',
            self::Support => 'پشتیبانی',
            self::Followup => 'پیگیری',
        };
    }
}
