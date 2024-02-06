<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Notify\Enums;

use App\Core\Notify\DTOs\EmailTheme;
use App\Core\Notify\Services\Notifications\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notifications\Templates\GeneralEmailNotificationTemplate;
use App\Core\Notify\Services\Notifications\Templates\GeneralInAppNotificationTemplate;
use App\Core\Notify\Services\Notifications\Templates\GeneralSMSNotificationTemplate;
use App\Core\Notify\Services\Notifications\Templates\GeneralTelegramNotificationTemplate;

enum NotificationChannel: string
{
    case SMS      = 'sms';
    case MAIL     = 'mail';
    case TELEGRAM = 'telegram';
    case APP      = 'app';

    public static function items(): array
    {
        $items = [];
        foreach (self::cases() as $channel) {
            $items[$channel->value] = $channel->toPersian();
        }

        return $items;
    }

    public static function activeChannels(): array
    {
        $actives = json_decode(setting('notification_channels'));
        $channels = [];
        foreach (self::cases() as $channel) {
            if (in_array($channel->value, $actives)) {
                $channels[] = $channel;
            }
        }

        return $channels;
    }

    public function isSms(): bool
    {
        return self::SMS === $this;
    }

    public function isMail(): bool
    {
        return self::MAIL === $this;
    }

    public function needsMobile(): bool
    {
        return $this->isSms() || $this->isTelegram();
    }

    public function isTelegram(): bool
    {
        return self::TELEGRAM === $this;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::APP      => 'درون برنامه',
            self::MAIL     => 'ایمیل',
            self::SMS      => 'پیامک',
            self::TELEGRAM => 'تلگرام',
        };
    }

    public function getNotificationTemplate(EmailTheme $emailTheme = EmailTheme::Simple): BaseNotificationTemplate
    {
        return match ($this) {
            self::APP      => new GeneralInAppNotificationTemplate(),
            self::MAIL     => new GeneralEmailNotificationTemplate($emailTheme),
            self::SMS      => new GeneralSMSNotificationTemplate(),
            self::TELEGRAM => new GeneralTelegramNotificationTemplate(),
        };
    }

    public function getNotificationType(): NotificationType
    {
        return match ($this) {
            self::APP      => NotificationType::INAPP,
            self::MAIL     => NotificationType::EMAIL,
            self::SMS      => NotificationType::SMS,
            self::TELEGRAM => NotificationType::TELEGRAM,
        };
    }
}
