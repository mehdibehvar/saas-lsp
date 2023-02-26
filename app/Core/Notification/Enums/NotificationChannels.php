<?php

namespace App\Core\Notification\Enums;

enum NotificationChannels: string
{
    case SMS = 'sms';
    case MAIL = 'mail';
    case TELEGRAM = 'telegram';
    case APP = 'app';

    public function toPersian(): string
    {
        return match ($this) {
            self::APP => 'درون برنامه',
            self::MAIL => 'ایمیل',
            self::SMS => 'اس ام اس',
            self::TELEGRAM => 'تلگرام',
        };
    }
}
