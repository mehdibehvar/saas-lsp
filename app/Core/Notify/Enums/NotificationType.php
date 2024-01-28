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

use App\Core\Notify\Exceptions\FromNameValueException;

enum NotificationType: int
{
    case INAPP = 0;

    case TELEGRAM = 1;

    case SMS = 2;

    case EMAIL = 3;

    public function toPersian(): string
    {
        return match ($this) {
            self::INAPP => 'درون برنامه ای',
            self::TELEGRAM => 'تلگرام',
            self::SMS => 'اس ام اس',
            self::EMAIL => 'ایمیل',
        };
    }

    public static function fromName(string $name): self
    {
        foreach (self::cases() as $status) {
            if ($name === $status->name) {
                return $status;
            }
        }

        throw new FromNameValueException("{$name} is not a valid backing value for enum " . self::class);
    }
}
