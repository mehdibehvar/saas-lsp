<?php

namespace App\Core\Notify\Notifications\Channels;

use App\Core\Notify\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Contracts\InAppTemplateInterface;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Notifications\Contracts\InAppChannelInterface;
use App\Core\Notify\Notifications\Contracts\NotificationChannelInterface;
use App\Core\User\Entities\User;

class InAppChannel implements NotificationChannelInterface, InAppChannelInterface
{
    public function send(NotificationUser $notification, BaseNotificationTemplate $template): bool
    {
        return $this->sendInApp($notification->user, $template);
    }

    public function sendInApp(User $user, InAppTemplateInterface $template): bool
    {
        return true;
    }
}
