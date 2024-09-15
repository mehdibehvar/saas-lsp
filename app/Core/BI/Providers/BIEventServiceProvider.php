<?php

namespace App\Core\BI\Providers;

use App\Core\BI\Services\TimelineBuilder\TimelineHandler;
use App\Core\General\Contracts\Events\BroadcastEvent;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class BIEventServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Event::listen('*', function ($eventName, array $data) {
            if (is_subclass_of($eventName, BroadcastEvent::class)) {
                (new TimelineHandler())->process($data[0]);
            }
        });
    }
}
