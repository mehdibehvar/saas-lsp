<?php

namespace App\Core\AutoAction\Providers;

use App\Core\AutoAction\Listeners\AutoActionListener;
use App\Core\Platform\Event\Entities\Event;
use App\Services\EventsMapService;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class AutoActionEventServiceProvider extends EventServiceProvider
{
    public function listens()
    {
        $listen = [];
        $events = EventsMapService::getInstance()->getEvents();
        if (!empty($events)) {
            foreach ($events as $event) {
                $listen[$event] = [AutoActionListener::class];
            }
        }

        return $listen;
    }
}
