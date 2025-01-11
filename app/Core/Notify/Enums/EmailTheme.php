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

enum EmailTheme: string
{
    case Default  = 'default';
    case Simple   = 'simple';
    case Common   = 'common';
    case Advanced = 'advanced';
    case OTP      = 'otp';

    public function getView(): string
    {
        return match ($this) {
            self::Simple => 'vendor.notifications.email',
            self::Default, self::Common, self::Advanced => 'emails.normal',
            self::OTP => 'emails.otp',
        };
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::Default  => 'پیشفرض',
            self::Simple   => 'ساده',
            self::Common   => 'معمولی',
            self::Advanced => 'پیشرفته',
            self::OTP      => 'کدیکبار مصرف',
        };
    }
}
