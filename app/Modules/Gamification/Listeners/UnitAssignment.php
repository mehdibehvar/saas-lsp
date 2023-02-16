<?php

namespace App\Modules\Gamification\Listeners;

use App\Core\Event\Entities\Event;
use App\Modules\Gamification\Contract\GamificationEvent;
use App\Modules\Gamification\Entities\UnitAssignmentCondition;
use App\Modules\Gamification\Entities\UserUnit;
use App\Modules\Gamification\Enums\UserUnitType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\Dispatchable;

class UnitAssignment
{
    use Dispatchable;

    public function handle(GamificationEvent $event)
    {
        $currentEvent = $this->getEvent(get_class($event));
        if (! $currentEvent) {
            return;
        }

        $assignmentConditions = $this->getAssignmentConditionsForCurrentEvent($currentEvent);

        foreach ($assignmentConditions as $assignmentCondition) {
            if ($this->eventIsAntiAction($event)) {
                $this->retrievingUnitFromTheUser($event, $currentEvent, $assignmentCondition);

                continue;
            }

            if ($this->unitAlreadyGivenToTheUser($event, $currentEvent, $assignmentCondition)
                || $this->isRejectByRequireCondition($event, $assignmentCondition)) {
                continue;
            }

            $this->giveUnitToTheUser($event, $currentEvent, $assignmentCondition);
        }
    }

    private function isRejectByRequireCondition(GamificationEvent $event, UnitAssignmentCondition $assignmentCondition): bool
    {
        $requiredConditions = $event::requiredConditions();
        $condition = $assignmentCondition->condition;
        if (! $condition || empty($condition)) {
            return false;
        }

        foreach ($condition as $key => $value) {
            if (isset($requiredConditions[$key])) {
                $requiredCondition = $requiredConditions[$key];
                $callback = $requiredCondition['callback'];
                if (is_callable($callback)) {
                    if (! $callback($event, $value)) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    private function eventIsAntiAction(GamificationEvent $event): bool
    {
        return isset($event::requiredConditions()['antiAction']);
    }

    private function getAntiAction(GamificationEvent $event): string
    {
        return $event::requiredConditions()['antiAction'];
    }

    private function unitAlreadyGivenToTheUser(GamificationEvent $event, Event $currentEvent, UnitAssignmentCondition $assignmentCondition): bool
    {
        $entityVarName = $event::entityVarName();
        $userIdColumn = $assignmentCondition->user_id_column;
        [$tableName, $column] = explode('.', $userIdColumn);
        $properties = $currentEvent->payload['properties'] ?? [];
        $varName = $properties[$tableName];

        return UserUnit::query()
            ->where('event_id', '=', $currentEvent->id)
            ->where('to_id', '=', $event->$varName->$column)
            ->where('unit_id', '=', $assignmentCondition->unit_id)
            ->where('entity_type', '=', get_class($event->$entityVarName))
            ->where('entity_id', '=', $event->$entityVarName->id)
            ->exists();
    }

    private function giveUnitToTheUser(GamificationEvent $event, Event $currentEvent, UnitAssignmentCondition $assignmentCondition): void
    {
        $entityVarName = $event::entityVarName();
        $userIdColumn = $assignmentCondition->user_id_column;
        [$tableName, $column] = explode('.', $userIdColumn);
        $properties = $currentEvent->payload['properties'] ?? [];
        $varName = $properties[$tableName];

        $userUnit = new UserUnit;
        $userUnit->event_id = $currentEvent->id;
        $userUnit->type = UserUnitType::EARN;
        $userUnit->to_id = $event->$varName->$column;
        $userUnit->unit_id = $assignmentCondition->unit_id;
        $userUnit->count = $assignmentCondition->count;
        $userUnit->entity_type = get_class($event->$entityVarName);
        $userUnit->entity_id = $event->$entityVarName->id;
        $userUnit->payload = ['description' => $event::toPersian()];
        $userUnit->save();
    }

    private function getAssignmentConditionsForCurrentEvent(Event $currentEvent): array|Collection
    {
        return UnitAssignmentCondition::query()
            ->whereHas('event', function (Builder $query) use ($currentEvent) {
                $query->where('id', '=', $currentEvent->id);
            })
            ->orderByDesc('priority')
            ->get();
    }

    private function getEvent($eventName): null|Event
    {
        return Event::query()
            ->where('event', '=', $eventName)
            ->first();
    }

    private function retrievingUnitFromTheUser(GamificationEvent $event, Event $currentEvent, UnitAssignmentCondition $assignmentCondition): void
    {
        if (! class_exists(($antiAction = $this->getAntiAction($event)))) {
            return;
        }
        $antiEvent = $this->getEvent($antiAction);
        $entityVarName = $event::entityVarName();
        $userIdColumn = $assignmentCondition->user_id_column;
        [$tableName, $column] = explode('.', $userIdColumn);
        $properties = $currentEvent->payload['properties'] ?? [];
        $varName = $properties[$tableName];

        UserUnit::query()
            ->where('type', '=', UserUnitType::EARN->value)
            ->whereNull('from_id')
            ->where('to_id', '=', $event->$varName->$column)
            ->where('unit_id', '=', $assignmentCondition->unit_id)
            ->where('event_id', '=', $antiEvent->getKey())
            ->where('entity_type', '=', get_class($event->$entityVarName))
            ->where('entity_id', '=', $event->$entityVarName->id)
            ->delete();
    }
}
