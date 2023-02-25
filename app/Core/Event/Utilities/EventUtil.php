<?php

namespace App\Core\Event\Utilities;

use App\Core\Event\Entities\Event;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\User\Entities\User;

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

    public static function getTargetUser(BusinessEvent $businessEvent, Event $currentEvent, string $userIdColumn): ?User
    {
        [$tableName, $column] = explode('.', $userIdColumn);
        $properties = $currentEvent->payload['properties'] ?? [];
        $varName = $properties[$tableName];
        $userId = $businessEvent->$varName->$column;

        return User::query()->find($userId);
    }

    public static function areRequireConditionTrue(BusinessEvent $gamificationEvent, array $requiredConditions, array $conditions): bool
    {
        if (! $conditions || empty($conditions)) {
            return true;
        }

        foreach ($requiredConditions as $key => $requiredCondition) {
            if (! isset($conditions[$key])) {
                continue;
            }
            $callback = $requiredCondition['callback'];
            if (! is_callable($callback)) {
                continue;
            }
            if (! $callback($gamificationEvent, $conditions)) {
                return false;
            }
        }

        return true;
    }
}
