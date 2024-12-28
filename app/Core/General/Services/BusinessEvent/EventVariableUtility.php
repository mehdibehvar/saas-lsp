<?php

namespace App\Core\General\Services\BusinessEvent;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Utilities\TextVariableInjector;
use App\Core\Platform\Event\Entities\Event;

class EventVariableUtility
{
    public static function getVariables(BusinessEvent|Event|string $event): array
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (!method_exists($event, 'customVariables')) {
            return [];
        }

        return array_merge($event::customVariables(), $event::actorVariables());
    }

    public static function applyVariables(BusinessEvent $event, ?string $message): ?string
    {
        if (null === $message) {
            return null;
        }
        $customVariables = self::getVariables($event);

        return TextVariableInjector::inject($customVariables, $event, $message);
    }

    public static function getVariableKeys(BusinessEvent|Event|string $event): array
    {
        return array_keys(self::getVariables($event));
    }
}
