<?php

namespace App\Modules\Support\Listeners;

use App\Modules\Support\Events\ReplyCreated;
use App\Modules\Support\Events\TopicCreated;
use App\Modules\Support\Notifications\SupportNotification;
use App\Modules\Support\Contracts\SupportNotificationHandler;
use App\Modules\Support\Services\Notification\TopicNotificationManager;

class SendTopicNotifications
{
    public function handle(TopicCreated|ReplyCreated $event): void
    {
        (new TopicNotificationManager($event->topic))->handle();
    }
}
