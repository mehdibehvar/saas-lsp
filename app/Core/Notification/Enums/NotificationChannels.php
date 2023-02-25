<?php

namespace App\Core\Notification\Enums;

enum NotificationChannels: string
{
    case APP = 'app';
    case MAIL = 'mail';
    case SMS = 'sms';
    case TELEGRAM = 'telegram';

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
