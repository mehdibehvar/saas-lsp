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

namespace App\Core\Notify\Mappers;

use App\Core\Notify\DTOs\NotifyContent;
use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Entities\EventNotifyConfigChannel;
use App\Core\Notify\Enums\NotificationChannel;

class EventNotifyConfigChannelMapper
{
    public static function entityMap(
        EventNotifyConfig          $eventNotifyConfig,
        EventNotifyConfigChannel   $notifyConfigChannel,
        NotifyContent              $content,
        NotificationChannel|string $channel,
    ): EventNotifyConfigChannel {
        $channel = is_string($channel) ? NotificationChannel::from($channel) : $channel;
        $notifyConfigChannel->event_notify_config_id = $eventNotifyConfig->id;
        $notifyConfigChannel->channel = $channel;
        $notifyConfigChannel->message = $content->getChannelMessage($channel);
        $notifyConfigChannel->email_subject = $content->getSubject();
        $notifyConfigChannel->email_theme = $content->getMailTheme();
        $notifyConfigChannel->notification_template_id = null;
        $notifyConfigChannel->is_active = true;

        return $notifyConfigChannel;
    }
}
