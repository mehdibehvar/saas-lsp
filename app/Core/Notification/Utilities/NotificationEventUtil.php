<?php

namespace App\Core\Notification\Utilities;

use App\Core\Event\Entities\Event;
use App\Core\General\Contracts\Events\BusinessEvent;
use Illuminate\Http\Request;

class NotificationEventUtil
{
    public static function getRequiredConditions(Event|BusinessEvent|string $event): array
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (! method_exists($event, 'notificationConditions')) {
            return [];
        }

        return $event::notificationConditions();
    }

    public static function getConditionProperties(Event|BusinessEvent|string $event, Request $request): array
    {
        $notificationCondition = [];
        $conditions = self::getRequiredConditions($event);

        foreach ($conditions as $key => $condition) {
            if (! ($value = $request->get($key))) {
                continue;
            }
            $notificationCondition[$key] = $value;
        }

        return $notificationCondition;
    }
}
