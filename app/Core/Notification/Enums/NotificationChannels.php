<?php

namespace App\Core\Notification\Enums;

enum NotificationChannels: string
{
    case APP = 'app';
    case EMAIL = 'email';
    case SMS = 'sms';
    case TELEGRAM = 'telegram';

    public function toPersian(): string
    {
        return match ($this) {
            self::APP => 'درون برنامه',
            self::EMAIL => 'ایمیل',
            self::SMS => 'اس ام اس',
            self::TELEGRAM => 'تلگرام',
        };
    }
}
