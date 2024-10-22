<?php

namespace App\Core\Notify\Services\BusinessNotification\Channels;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notify\Contracts\NotificationChannelInterface;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\Utilities\NotificationChannelChecker;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;

class EmailNotificationChannel implements NotificationChannelInterface
{
    public function canSend(array $inputs, array $channels): bool
    {
        return NotificationChannelChecker::canEmailBeSent($inputs, $channels);
    }

    public function setContent(NotificationContent $content, BusinessEvent $event, $notification): void
    {
        $content->setMailContent(BusinessEventUtil::applyCustomVariables($event, $notification->content_mail))
            ->setMailTheme($notification->mail_theme);
    }
}
