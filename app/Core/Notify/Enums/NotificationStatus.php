<?php

namespace App\Core\Notify\Enums;

enum NotificationStatus: string
{
    case INIT = 'init';
    case Sending = 'sending';
    case Sent = 'sent';
    case Failed = 'failed';

    public function isSent(): bool
    {
        return self::Sent === $this;
    }

    public function isEditable(): bool
    {
        return in_array($this, [self::INIT, self::Sending]);
    }

    public function toPersian(): string
    {
        return match($this) {
            self::INIT => 'ایجاد شده',
            self::Sending => 'درحال ارسال',
            self::Sent => 'ارسال شده',
            self::Failed => 'ارسال ناموفق',
        };
    }
}
