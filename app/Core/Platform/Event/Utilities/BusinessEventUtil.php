<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Platform\Event\Utilities;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Entities\Event;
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
            ->toArray()
        ;
    }

    public static function getEvent($eventClassName): ?Event
    {
        return Event::query()
            ->where('event', '=', $eventClassName)
            ->first()
        ;
    }

    public static function eventIsValid(?Event $event): bool
    {
        return $event && class_exists($event->event);
    }

    public static function getEntity(BusinessEvent $businessEvent): ?Model
    {
        $varName = $businessEvent::entityVarName();

        return $businessEvent->{$varName} ?? null;
    }

    public static function getActor(BusinessEvent $businessEvent): ?User
    {
        return $businessEvent->user;
    }

    public static function getTargetUser(BusinessEvent $businessEvent, Event $currentEvent, string $userIdColumn): ?User
    {
        list($tableName, $column) = explode('.', $userIdColumn);
        $properties               = $currentEvent->payload['properties'] ?? [];
        $varName                  = $properties[$tableName]              ?? null;
        if (empty($varName)) {
            return null;
        }
        $userId = $businessEvent->{$varName}->{$column};
        $user = User::query()->find($userId);
        $filteredUsers = $businessEvent->filterRecipients([$user]);

        return !empty($filteredUsers) ? $filteredUsers[0] : null;
    }

    public static function getConditionProperties(BusinessEvent|Event|string $event, array $requestData): array
    {
        $properties = [];
        $conditions = self::getConditions($event);

        foreach ($conditions as $key => $condition) {
            $value = $requestData[$key];
            if (null === $value) {
                continue;
            }
            $properties[$key] = $value;
        }

        return $properties;
    }

    public static function getConditions(BusinessEvent|Event|string $event): array
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (!method_exists($event, 'conditions')) {
            return [];
        }

        return $event::conditions();
    }

    public static function areRequireConditionTrue(
        BusinessEvent $businessEvent,
        array $properties
    ): bool {
        if (empty($properties)) {
            return true;
        }

        foreach (self::getConditions($businessEvent) as $key => $condition) {
            if (!self::checkCondition($businessEvent, $key, $condition, $properties)) {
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

    public static function getAntiAction(BusinessEvent|Event|string $event): ?string
    {
        if (!self::isAntiAction($event)) {
            return null;
        }

        return self::getConditions($event)['antiAction'];
    }

    public static function getLabelAntiAction(Event $event)
    {
        return self::getConditions($event)['label'] ?? null;
    }

    public static function userPositionIsValid(User $user, array $positions): bool
    {
        return $positions && \in_array($user->position?->name_en, $positions, true);
    }

    public static function getCustomVariables(BusinessEvent|Event|string $event): array
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (!method_exists($event, 'customVariables')) {
            return [];
        }

        return array_merge($event::customVariables(), $event::actorVariables());
    }

    public static function applyCustomVariables(BusinessEvent $event, string $message)
    {
        $customVariables = self::getCustomVariables($event);
        foreach ($customVariables as $key => $callback) {
            if (!\is_callable($callback)) {
                continue;
            }
            $message = str_replace("#{$key}#", (string) $callback($event), $message);
        }

        return $message;
    }

    public static function getCustomVariableKeys(BusinessEvent|Event|string $event): array
    {
        return array_keys(self::getCustomVariables($event));
    }

    public static function validateEntityVarName(BusinessEvent $event): bool
    {
        $eventClass    = class_basename($event);
        $entityVarName = $event::entityVarName();
        if (!isset($event->{$entityVarName}) || !$event->{$entityVarName}) {
            // When the varName is invalid or null.
            Log::error(
                "The business events handler tried to handle event but failed because the varName is invalid. \n
                varName value is:{$entityVarName} on Event {$eventClass}",
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
            );

            return false;
        }

        return true;
    }

    private static function checkCondition(
        BusinessEvent $businessEvent,
        string $key,
        array $condition,
        array $properties
    ): bool {
        $callback = $condition['callback'];
        // if not exists condition or invalid condition
        if (!isset($properties[$key]) || !\is_callable($callback)) {
            return true;
        }

        if ($callback($businessEvent, $properties)) {
            return true;
        }

        return false;
    }
}
