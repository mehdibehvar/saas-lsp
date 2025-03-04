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

namespace App\Core\User\Enums;

use App\Core\Notify\Enums\NotificationChannel;
use App\Core\User\Services\Auth\Types\AuthType;
use App\Core\User\Services\OTPService\Exceptions\OTPException;

enum UniqueKeyTypes: string
{
    case Mobile       = 'mobile';
    case Email        = 'email';
    case Username     = 'username';
    case NationalCode = 'national_code';

    public function isEmail(): bool
    {
        return self::Email === $this;
    }

    public function isMobile(): bool
    {
        return self::Mobile === $this;
    }

    public function getChannel(): NotificationChannel
    {
        return match ($this) {
            self::Mobile => NotificationChannel::SMS,
            self::Email  => NotificationChannel::EMAIL,
            default      => OTPException::invalidChannel(),
        };
    }

    public function getAuthenticationProvider(): AuthType
    {
        return match ($this) {
            self::Mobile, self::Email => AuthType::OTP,
            default => AuthType::Password,
        };
    }
}
