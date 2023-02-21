<?php

namespace App\Modules\Gamification\Shared\Utilities;

use App\Core\Event\Entities\Event;
use App\Modules\Gamification\Gift\Entities\GiftUnlockCondition;
use App\Modules\Gamification\Shared\Contract\GamificationEvent;
use App\Modules\Gamification\Unit\Entities\UnitAssignmentCondition;
use Illuminate\Http\Request;

class GamificationEventUtil
{
    public static function getEvents(): array
    {
        return Event::query()
            ->where('interface', '=', GamificationEvent::class)
            ->pluck('name_fa', 'id')
            ->toArray();
    }

    public function getEvent($gamificationEventClassName): null|Event
    {
        return Event::query()
            ->where('event', '=', $gamificationEventClassName)
            ->first();
    }

    public static function getRequiredConditions(Event|GamificationEvent $event): array
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (! method_exists($event, 'requiredConditions')) {
            return [];
        }

        return $event::requiredConditions();
    }

    public static function getAssignmentConditionProperties(Event|GamificationEvent $event, Request $request): array
    {
        $event = $event instanceof Event ? $event->event : $event;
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
        if (! method_exists($event, 'requiredConditions')) {
            return false;
        }

        return isset($event::requiredConditions()['antiAction']);
    }

    public static function getAntiAction(Event|GamificationEvent $event): ?string
    {
        $event = $event instanceof Event ? $event->event : $event;
        if (! self::isAntiAction($event)) {
            return false;
        }

        return $event::requiredConditions()['antiAction'];
    }

    public static function areRequireConditionTrue(GamificationEvent $gamificationEvent, UnitAssignmentCondition|GiftUnlockCondition $objectCondition): bool
    {
        $requiredConditions = self::getRequiredConditions($gamificationEvent);
        $conditions = $objectCondition->condition;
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

    public static function getTargetUserId(GamificationEvent $gamificationEvent, Event $currentEvent, UnitAssignmentCondition|GiftUnlockCondition $objectCondition): array
    {
        $userIdColumn = $objectCondition->user_id_column;
        [$tableName, $column] = explode('.', $userIdColumn);
        $properties = $currentEvent->payload['properties'] ?? [];
        $varName = $properties[$tableName];

        return $gamificationEvent->$varName->$column;
    }
}
