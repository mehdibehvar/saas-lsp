<?php

namespace App\Core\Notify\Tests;

use App\Services\EventsMapService;

trait EventsDataProvider
{
    public static function eventsProvider(): array
    {
        $eventService = EventsMapService::getInstance(getcwd());
        $eventService->reset();

        return array_map(fn($event) => [$event], $eventService->getEvents());
    }
}
