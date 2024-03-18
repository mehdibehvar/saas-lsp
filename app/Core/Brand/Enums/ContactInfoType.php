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

namespace App\Core\Brand\Enums;

use App\Core\General\Contracts\EnumCasesWithName;

enum ContactInfoType: int
{
    use EnumCasesWithName;
    case Website         = 1;
    case Instagram       = 2;
    case Telegram        = 3;
    case X               = 4;
    case Twitch          = 5;
    case Youtube         = 6;
    case LinkedIn        = 7;
    case Reddit          = 8;
    case TikTok          = 9;
    case Facebook        = 10;
    case Pinterest       = 11;
    case Medium          = 12;
    case Whatsapp        = 13;
    case Email           = 14;
    case Mobile          = 15;
    case TelephoneNumber = 16;
    case Address         = 17;

    public function toPersian(): string
    {
        return match ($this) {
            self::Website         => 'وب سایت',
            self::Instagram       => 'اینستاگرام',
            self::Telegram        => 'تلگرام',
            self::X               => 'X',
            self::Twitch          => 'توییچ',
            self::Youtube         => 'یوتوب',
            self::LinkedIn        => 'لینکدین',
            self::Reddit          => 'ردیت',
            self::TikTok          => 'تیک تاک',
            self::Facebook        => 'فیسبوک',
            self::Pinterest       => 'پینترست',
            self::Medium          => 'مدیوم',
            self::Whatsapp        => 'واتس اپ',
            self::Email           => 'ایمیل',
            self::Mobile          => 'موبایل',
            self::TelephoneNumber => 'تلفن ثابت',
            self::Address         => 'آدرس',
        };
    }

    public function icon(): ?string
    {
        return match ($this) {
            self::Mobile => 'si-smartphone',
            default      => null,
        };
    }

    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $item) {
            if ($name === $item->name) {
                return $item;
            }
        }

        return null;
    }

    public function link($value): ?string
    {
        return match ($this) {
            self::Instagram => sprintf('https://www.instagram.com/%s', $value),
            self::Telegram  => sprintf('https://t.me/%s', $value),
            self::X         => sprintf('https://twitter.com/%s', $value),
            self::Twitch    => sprintf('https://twitch.tv/%s', $value),
            self::Youtube   => sprintf('https://www.youtube.com/%s', $value),
            self::LinkedIn  => sprintf('https://www.linkedin.com/in/%s', $value),
            self::Reddit    => sprintf('https://www.reddit.com/r/%s', $value),
            self::TikTok    => sprintf('https://www.tiktok.com/%s', $value),
            self::Facebook  => sprintf('https://www.facebook.com/%s', $value),
            self::Pinterest => sprintf('https://www.pinterest.com/%s', $value),
            self::Medium    => sprintf('https://medium.com/%s', $value),
            default         => null,
        };
    }

    public function canBeCopied(): bool
    {
        return match ($this) {
            self::Email           => true,
            self::Mobile          => true,
            self::TelephoneNumber => true,
            default               => false,
        };
    }
}
