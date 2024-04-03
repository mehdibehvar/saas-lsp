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

use App\Core\Notify\DTOs\AnonymousNotification;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notification\Contracts\Channels\InAppChannelInterface;
use App\Core\Notify\Services\Notification\Contracts\Channels\NotificationChannelInterface;
use App\Core\Notify\Services\Notification\Contracts\InAppTemplateInterface;
use RuntimeException;

class InAppChannel implements NotificationChannelInterface, InAppChannelInterface
{
    public function send(
        AnonymousNotification|NotificationUser $notification,
        BaseNotificationTemplate $template
    ): bool {
        if ($notification instanceof AnonymousNotification) {
            throw new RuntimeException('You cannot send in-app notifications to guests');
        }

        return $this->sendInApp($notification, $template);
    }

    public function sendInApp(
        AnonymousNotification|NotificationUser $notification,
        InAppTemplateInterface $template
    ): bool {
        return true;
    }
}
