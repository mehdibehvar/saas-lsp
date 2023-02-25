<?php

namespace App\Core\Event\Utilities;

use App\Core\Event\Entities\Event;

class EventUtil
{
    public static function getEvents($interface): array
    {
        return Event::query()
            ->where('interface', '=', $interface)
            ->pluck('name_fa', 'id')
            ->toArray();
    }

    public static function getEvent($eventClassName): null|Event
    {
        return Event::query()
            ->where('event', '=', $eventClassName)
            ->first();
    }

    public static function eventIsValid(?Event $event): bool
    {
        return $event && class_exists($event->event);
    }
}
