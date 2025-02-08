<?php

namespace App\Core\General\Services\BusinessEvent;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Entities\Event;

class EventVariableExtractor
{
    public static function extract(BusinessEvent|Event|string $event): array
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (!method_exists($event, 'customVariables')) {
            return [];
        }

        return array_merge(
            $event::globalVariables(),
            $event::actorVariables(),
            $event::customVariables(),
        );
    }

    public static function extractKeys(BusinessEvent|Event|string $event): array
    {
        return array_keys(self::extract($event));
    }
}
