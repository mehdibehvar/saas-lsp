<?php

declare(strict_types=1);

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

use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notification\Templates\GeneralEmailNotificationTemplate;
use App\Core\Notify\Services\Notification\Templates\GeneralInAppNotificationTemplate;
use App\Core\Notify\Services\Notification\Templates\GeneralSMSNotificationTemplate;
use App\Core\Notify\Services\Notification\Templates\GeneralTelegramNotificationTemplate;

enum NotificationChannel: string
{
    case INAPP = 'inapp';

    case TELEGRAM = 'telegram';

    case SMS = 'sms';

    case EMAIL = 'email';

    case ID = 'id';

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
            if (\in_array($channel->value, $actives, true)) {
                $channels[] = $channel;
            }
        }

        return array_reverse($channels);
    }

    public function isSms(): bool
    {
        return $this === self::SMS;
    }

    public function isEmail(): bool
    {
        return $this === self::EMAIL;
    }

    public function isTelegram(): bool
    {
        return $this === self::TELEGRAM;
    }

    public function needsMobile(): bool
    {
        return $this->isSms() || $this->isTelegram();
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::INAPP => 'درون برنامه ای',
            self::TELEGRAM => 'تلگرام',
            self::SMS => 'پیامک',
            self::EMAIL => 'ایمیل',
        };
    }

    public function getDefaultTemplate(
        NotificationContent $content
    ): BaseNotificationTemplate {
        $template = match ($this) {
            self::INAPP => new GeneralInAppNotificationTemplate(),
            self::EMAIL => (new GeneralEmailNotificationTemplate())
                ->setTheme($content->getMailTheme())
                ->setMailSubject($content->getSubject()),
            self::SMS => new GeneralSMSNotificationTemplate(),
            self::TELEGRAM => new GeneralTelegramNotificationTemplate(),
        };
        $template->addMessage(config('app.locale'), $content->getChannelMessage($this));

        return $template;
    }
}
