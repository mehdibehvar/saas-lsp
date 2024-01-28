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

enum NotificationStatus: int
{
    case INIT = 0;

    case QUEUED = 1;

    case SENT = 2;

    case READ = 3;

    case FAILED = 4;

    case TRYING_TO_SEND = 5;

    public function toPersian(): array|string
    {
        return match ($this) {
            NotificationStatus::INIT           => __('Notification::statuses.init'),
            NotificationStatus::QUEUED         => __('Notification::statuses.queued'),
            NotificationStatus::SENT           => __('Notification::statuses.sent'),
            NotificationStatus::READ           => __('Notification::statuses.read'),
            NotificationStatus::FAILED         => __('Notification::statuses.failed'),
            NotificationStatus::TRYING_TO_SEND => __('Notification::statuses.trying_to_send'),
        };
    }
}
