<?php

namespace App\Core\Notification\Providers;

use App\Core\Platform\Event\Entities\Event;
use App\Core\Notification\Listeners\NotificationSender;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class NotificationEventServiceProvider extends EventServiceProvider
{
    public function listens()
    {
        $listen = [];
        $events = Event::getAllBusinessEvents();
        if (is_array($events) && !empty($events)) {
            foreach ($events as $event) {
                $listen[$event] = [NotificationSender::class];
            }
        }

        return $listen;
    }
}
