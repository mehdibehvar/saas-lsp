<?php

namespace App\Core\Notify\Enums;

enum NotificationType: string
{
    case Custom = 'custom';

    case Mass = 'mass';

    case EventBase = 'event_base';

    case Support = 'support';

    public function toPersian(): string
    {
        return match ($this) {
            self::Custom => 'سفارشی',
            self::Mass => 'جمعی',
            self::EventBase => 'براساس رویداد',
            self::Support => 'پشتیبانی',
        };
    }
}
