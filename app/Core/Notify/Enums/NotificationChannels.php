<?php

namespace App\Core\Notify\Enums;

use App\Core\Notify\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Templates\GeneralEmailNotificationTemplate;
use App\Core\Notify\Templates\GeneralInAppNotificationTemplate;
use App\Core\Notify\Templates\GeneralSMSNotificationTemplate;
use App\Core\Notify\Templates\GeneralTelegramNotificationTemplate;

enum NotificationChannels: string
{
    case SMS = 'sms';
    case MAIL = 'mail';
    case TELEGRAM = 'telegram';
    case APP = 'app';

    public function isSms(): bool
    {
        return $this == self::SMS;
    }

    public function isMail(): bool
    {
        return $this == self::MAIL;
    }

    public function needsMobile(): bool
    {
        return $this->isSms() || $this->isTelegram();
    }

    public function isTelegram(): bool
    {
        return $this == self::TELEGRAM;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::APP => 'درون برنامه',
            self::MAIL => 'ایمیل',
            self::SMS => 'پیامک',
            self::TELEGRAM => 'تلگرام',
        };
    }

    public function getNotificationTemplate(): BaseNotificationTemplate
    {
        return match ($this) {
            self::APP => new GeneralInAppNotificationTemplate(),
            self::MAIL => new GeneralEmailNotificationTemplate(),
            self::SMS => new GeneralSMSNotificationTemplate(),
            self::TELEGRAM => new GeneralTelegramNotificationTemplate(),
        };
    }

    public function getNotificationType(): NotificationType
    {
        return match ($this) {
            self::APP => NotificationType::INAPP,
            self::MAIL => NotificationType::EMAIL,
            self::SMS => NotificationType::SMS,
            self::TELEGRAM => NotificationType::TELEGRAM,
        };
    }
}
