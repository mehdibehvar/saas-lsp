<?php

namespace App\Core\Notify\Notifications;

use Illuminate\Support\Manager;
use App\Core\Notify\Notifications\Channels\EmailChannel;
use App\Core\Notify\Notifications\Channels\InAppChannel;
use App\Core\Notify\Notifications\Channels\SMSChannel;
use App\Core\Notify\Notifications\Channels\TelegramChannel;
use App\Core\Notify\Notifications\Contracts\NotificationChannelInterface;

class NotificationManager extends Manager
{
    public function channel(string $channel = null)
    {
        return $this->driver($channel);
    }

    public function getDefaultDriver(): NotificationChannelInterface|string
    {
        return config('Notification.default_channel');
    }

    public function createSmsDriver(): NotificationChannelInterface
    {
        return app(SMSChannel::class);
    }

    public function createInAppDriver(): NotificationChannelInterface
    {
        return app(InAppChannel::class);
    }

    public function createEmailDriver(): NotificationChannelInterface
    {
        return app(EmailChannel::class);
    }

    public function createTelegramDriver(): NotificationChannelInterface
    {
        return app(TelegramChannel::class);
    }
}
