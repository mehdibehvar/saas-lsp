<?php

namespace App\Core\Notify\Enums;

enum NotificationStatus: int
{
    case INIT = 0;

    case QUEUED = 1;

    case SENT = 2;

    case READ = 3;

    case FAILED = 4;

    case TRYING_TO_SEND = 5;

    public function locale(): array|string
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
