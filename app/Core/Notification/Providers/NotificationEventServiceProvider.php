<?php

namespace App\Core\Notification\Providers;

use App\Core\Platform\Event\Entities\Event;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notification\Listeners\NotificationSender;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;
use Illuminate\Support\Facades\Cache;

class NotificationEventServiceProvider extends EventServiceProvider
{
    public function listens()
    {
        try {
            $events = Cache::remember('notification-business-events', 60 * 60 * 24 * 365, function () {
                return Event::query()
                    ->where('interface', '=', BusinessEvent::class)
                    ->pluck('event')
                    ->toArray();
            });
        } catch (Exception|QueryException $e) {
            $events = [];
        }

        $listen = [];
        foreach ($events as $event) {
            $listen[$event] = [NotificationSender::class];
        }

        return $listen;
    }
}
