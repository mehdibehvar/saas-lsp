<?php

namespace App\Modules\Gamification\Shared\Utilities;

use App\Core\Event\Entities\Event;
use App\Core\Event\Utilities\EventUtil;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Gamification\Gift\Entities\GiftUnlockCondition;
use App\Modules\Gamification\Unit\Entities\UnitAssignmentCondition;
use Illuminate\Http\Request;

class GamificationEventUtil
{
    public static function getRequiredConditions(Event|BusinessEvent|string $event): array
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (! method_exists($event, 'gamificationConditions')) {
            return [];
        }

        return $event::gamificationConditions();
    }

    public static function getConditionProperties(Event|BusinessEvent|string $event, Request $request): array
    {
        $assignmentCondition = [];
        $conditions = self::getRequiredConditions($event);

        foreach ($conditions as $key => $condition) {
            if (! ($value = $request->get($key))) {
                continue;
            }
            $assignmentCondition[$key] = $value;
        }

        return $assignmentCondition;
    }

    public static function isAntiAction($event): bool
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (! method_exists($event, 'gamificationConditions')) {
            return false;
        }

        return isset($event::gamificationConditions()['antiAction']);
    }

    public static function getAntiAction(Event|BusinessEvent|string $event): ?string
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (! self::isAntiAction($event)) {
            return false;
        }

        return $event::gamificationConditions()['antiAction'];
    }

    public static function areRequireConditionTrue(BusinessEvent $gamificationEvent, array $conditions): bool
    {
        $requiredConditions = self::getRequiredConditions($gamificationEvent);

        return EventUtil::areRequireConditionTrue($gamificationEvent, $requiredConditions, $conditions);
    }

    public static function getCommentUserIdColumn(Event $event, $column)
    {
        return $event->payload['columns'][$column] ?? $column;
    }

    public static function getLabelAntiAction(Event $event)
    {
        return self::getRequiredConditions($event)['label'] ?? null;
    }

    public static function UserRoleIsValid(User $targetUser, array|string|null $roles): bool
    {
        return $roles && $targetUser->hasRole($roles);
    }
}
