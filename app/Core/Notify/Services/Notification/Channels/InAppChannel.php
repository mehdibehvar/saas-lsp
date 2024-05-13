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

namespace App\Core\Notify\Services\Notification\Channels;

use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Entities\NotificationRecipient;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notification\Contracts\Channels\InAppChannelInterface;
use App\Core\Notify\Services\Notification\Contracts\Channels\NotificationChannelInterface;
use App\Core\Notify\Services\Notification\Contracts\InAppTemplateInterface;
use RuntimeException;

class InAppChannel implements NotificationChannelInterface, InAppChannelInterface
{
    public function send(
        NotificationRecipientDto|NotificationRecipient $notification,
        BaseNotificationTemplate                       $template
    ): bool {
        if (
            ($notification instanceof NotificationRecipientDto && is_null($notification->getUserId()))
            || ($notification instanceof NotificationRecipient && is_null($notification->user_id))
        ) {
            throw new RuntimeException('You cannot send in-app notifications to guest users.');
        }

        return $this->sendInApp($notification, $template);
    }

    public function sendInApp(
        NotificationRecipientDto|NotificationRecipient $notification,
        InAppTemplateInterface                      $template
    ): bool {
        return true;
    }
}
