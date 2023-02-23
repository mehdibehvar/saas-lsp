<?php

namespace App\Core\Notification\Contacts;

interface NotificationEvent
{
    public static function notificationConditions(): array;
}
