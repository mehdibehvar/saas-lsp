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

enum NotificationChannel: string
{
    case SMS      = 'sms';
    case MAIL     = 'mail';
    case TELEGRAM = 'telegram';
    case APP      = 'app';

    public function toPersian(): string
    {
        return match ($this) {
            self::APP      => 'درون برنامه',
            self::MAIL     => 'ایمیل',
            self::SMS      => 'پیامک',
            self::TELEGRAM => 'تلگرام',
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
