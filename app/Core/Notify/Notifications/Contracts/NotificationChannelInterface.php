<?php

namespace App\Core\Notify\Notifications\Contracts;

use App\Core\Notify\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Entities\NotificationUser;

interface NotificationChannelInterface
{
    public function send(NotificationUser $notification, BaseNotificationTemplate $template): mixed;
}
