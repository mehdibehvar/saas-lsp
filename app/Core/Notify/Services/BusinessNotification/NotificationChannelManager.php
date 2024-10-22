<?php

namespace App\Core\Notify\Services\BusinessNotification;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\Services\BusinessNotification\Channels\EmailNotificationChannel;
use App\Core\Notify\Services\BusinessNotification\Channels\InAppNotificationChannel;
use App\Core\Notify\Services\BusinessNotification\Channels\SmsNotificationChannel;
use App\Core\Notify\Services\BusinessNotification\Channels\TelegramNotificationChannel;

class NotificationChannelManager
{
    private array $channels = [];

    public function __construct()
    {
        $this->channels[] = new SmsNotificationChannel();
        $this->channels[] = new EmailNotificationChannel();
        $this->channels[] = new TelegramNotificationChannel();
        $this->channels[] = new InAppNotificationChannel();
    }

    public function sendNotifications(array $inputs, NotificationContent $content, BusinessEvent $event, $notification): void
    {
        foreach ($this->channels as $channel) {
            if ($channel->canSend($inputs, $notification->channels)) {
                $channel->setContent($content, $event, $notification);
            }
        }
    }
}
