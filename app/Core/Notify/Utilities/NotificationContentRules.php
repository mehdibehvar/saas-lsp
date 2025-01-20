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

namespace App\Core\Notify\Utilities;

use App\Core\Notify\Enums\NotificationChannel;
use Illuminate\Validation\Rule;

class NotificationContentRules
{
    public static function rules(
        array $channels,
        string $prefix = '',
        string $channelValidation = 'required|array'
    ): array {
        return [
            "{$prefix}title"      => 'required|string|max:255',
            "{$prefix}channels"   => $channelValidation,
            "{$prefix}channels.*" => [
                'string',
                'in:' . implode(',', array_column(NotificationChannel::cases(), 'value')),
            ],
            "{$prefix}content_sms" => [
                Rule::requiredIf(static fn () => \in_array(NotificationChannel::SMS->value, $channels, true)),
                'nullable',
                'string',
            ],
            "{$prefix}payload.mail_title" => [
                Rule::requiredIf(static fn () => \in_array(NotificationChannel::EMAIL->value, $channels, true)),
                'nullable',
                'string',
            ],
            "{$prefix}payload.mail_theme" => [
                'nullable',
                'string',
            ],
            "{$prefix}content_mail" => [
                Rule::requiredIf(static fn () => \in_array(NotificationChannel::EMAIL->value, $channels, true)),
                'nullable',
                'string',
            ],
            "{$prefix}content_app" => [
                Rule::requiredIf(static fn () => \in_array(NotificationChannel::INAPP->value, $channels, true)),
                'nullable',
                'string',
            ],
            "{$prefix}content_telegram" => [
                Rule::requiredIf(static fn () => \in_array(NotificationChannel::TELEGRAM->value, $channels, true)),
                'nullable',
                'string',
            ],
        ];
    }

    public static function attributes(string $prefix = ''): array
    {
        return [
            "{$prefix}title"              => 'عنوان',
            "{$prefix}channels"           => 'چنل‌ها',
            "{$prefix}content_sms"        => 'محتوای پیام',
            "{$prefix}content_mail"       => 'محتوای پیام',
            "{$prefix}content_app"        => 'محتوای پیام',
            "{$prefix}content_telegram"   => 'محتوای پیام',
            "{$prefix}payload.mail_title" => 'عنوان ایمیل',
            "{$prefix}payload.mail_theme" => 'قالب ایمیل',
        ];
    }
}
