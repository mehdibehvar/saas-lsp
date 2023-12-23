<?php

namespace App\Core\Notify\Providers;

use App\Core\Platform\Event\Entities\Event;
use App\Core\Notify\Listeners\BusinessEventNotifier;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class NotifyEventServiceProvider extends EventServiceProvider
{
    public function listens()
    {
        $listen = [];
        $events = Event::getAllBusinessEvents();
        if (is_array($events) && !empty($events)) {
            foreach ($events as $event) {
                $listen[$event] = [BusinessEventNotifier::class];
            }
        }

        return $listen;
    }
}
