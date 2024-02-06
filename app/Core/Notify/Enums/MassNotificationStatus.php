<?php

namespace App\Core\Notify\Enums;

enum MassNotificationStatus: string
{
    case Pending = 'pending';
    case Sending = 'sending';
    case Sent = 'sent';

    public function toPersian(): string
    {
        return match($this) {
            self::Pending => 'ارسال نشده',
            self::Sending => 'درحال ارسال',
            self::Sent => 'ارسال شده',
        };
    }
}
