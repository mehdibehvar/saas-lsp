<?php

namespace App\Core\Platform\Event\Utilities;

use App\Core\Platform\Event\Entities\Event;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class BusinessEventUtil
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

    public static function getEntity(BusinessEvent $businessEvent): ?Model
    {
        $varName = $businessEvent::entityVarName();

        return $businessEvent->$varName ?? null;
    }

    public static function getActor(BusinessEvent $businessEvent): ?User
    {
        return $businessEvent->user;
    }

    public static function getTargetUser(BusinessEvent $businessEvent, Event $currentEvent, string $userIdColumn): ?User
    {
        [$tableName, $column] = explode('.', $userIdColumn);
        $properties = $currentEvent->payload['properties'] ?? [];
        $varName = $properties[$tableName];
        $userId = $businessEvent->$varName->$column;

        return User::query()->find($userId);
    }

    public static function getConditionProperties(Event|BusinessEvent|string $event, array $requestData): array
    {
        $properties = [];
        $conditions = self::getConditions($event);

        foreach ($conditions as $key => $condition) {
            if (! ($value = $requestData[$key])) {
                continue;
            }
            $properties[$key] = $value;
        }

        return $properties;
    }

    public static function getConditions(Event|BusinessEvent|string $event): array
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (! method_exists($event, 'conditions')) {
            return [];
        }

        return $event::conditions();
    }

    public static function areRequireConditionTrue(BusinessEvent $businessEvent, array $properties): bool
    {
        if (empty($properties)) {
            return true;
        }

        foreach (self::getConditions($businessEvent) as $key => $condition) {
            if (! isset($properties[$key])) {
                continue;
            }

            $callback = $condition['callback'];
            if (! is_callable($callback)) {
                continue;
            }

            if (! $callback($businessEvent, $properties)) {
                return false;
            }
        }

        return true;
    }

    public static function getCommentUserIdColumn(Event $event, $column)
    {
        return $event->payload['columns'][$column] ?? $column;
    }

    public static function isAntiAction($event): bool
    {
        return isset(self::getConditions($event)['antiAction']);
    }

    public static function getAntiAction(Event|BusinessEvent|string $event): ?string
    {
        if (! self::isAntiAction($event)) {
            return false;
        }

        return self::getConditions($event)['antiAction'];
    }

    public static function getLabelAntiAction(Event $event)
    {
        return self::getConditions($event)['label'] ?? null;
    }

    public static function userPositionIsValid(User $user, array $positions): bool
    {
        return $positions && in_array($user->position?->name_en, $positions);
    }

    public static function getCustomVariables(Event|BusinessEvent|string $event): array
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (! method_exists($event, 'customVariables')) {
            return [];
        }

        return array_merge($event::customVariables(), $event::actorVariables());
    }

    public static function applyCustomVariables(BusinessEvent $event, string $message)
    {
        $customVariables = BusinessEventUtil::getCustomVariables($event);
        foreach ($customVariables as $key => $callback) {
            if (! is_callable($callback)) {
                continue;
            }
            $message = str_replace("#$key#", $callback($event), $message);
        }

        return $message;
    }

    public static function getCustomVariableKeys(Event|BusinessEvent|string $event): array
    {
        return array_keys(self::getCustomVariables($event));
    }

    public static function validateEntityVarName(BusinessEvent $event): bool
    {
        $gamificationEventClass = class_basename($event);
        $entityVarName = $event::entityVarName();
        if (!isset($event->$entityVarName) || !$event->$entityVarName) {
            // When the varName is invalid or null.
            Log::error(
                "The business events handler tried to handle event but failed because the varName is invalid. \n
                varName value is:$entityVarName on Event $gamificationEventClass",
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
            );

            return false;
        }

        return true;
    }
}
