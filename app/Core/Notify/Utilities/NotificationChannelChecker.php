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

namespace App\Core\Notify\Utilities;

use App\Core\Notify\Enums\NotificationChannel;

class NotificationChannelChecker
{
    public static function canEmailBeSent(array $inputs, array $channels): bool
    {
        $activeChannels = NotificationChannel::activeChannels();

        return ! empty($inputs['email'])
            && is_valid_email($inputs['email'])
            && \in_array(NotificationChannel::EMAIL->value, $channels, true)
            && \in_array(NotificationChannel::EMAIL, $activeChannels, true);
    }

    public static function canTelegramMessageBeSent(array $inputs, array $channels): bool
    {
        $activeChannels = NotificationChannel::activeChannels();

        return ! empty($inputs['telegram_chat_id'])
            && \in_array('telegram', $channels, true)
            && \in_array(NotificationChannel::TELEGRAM, $activeChannels, true);
    }

    public static function canSmsBeSent(array $inputs, array $channels): bool
    {
        $activeChannels = NotificationChannel::activeChannels();

        return ! empty($inputs['mobile'])
            && is_valid_mobile($inputs['mobile'])
            && \in_array(NotificationChannel::SMS->value, $channels, true)
            && \in_array(NotificationChannel::SMS, $activeChannels, true);
    }

    public static function canInAppNotificationBeSent(array $inputs, array $channels): bool
    {
        return \in_array(NotificationChannel::INAPP->value, $channels, true);
    }
}
