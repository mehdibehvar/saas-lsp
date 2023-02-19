<?php

namespace App\Modules\Gamification\Unit\Listeners;

use App\Core\Event\Entities\Event;
use App\Modules\Gamification\Shared\Contract\GamificationEvent;
use App\Modules\Gamification\Unit\Entities\UnitAssignmentCondition;
use App\Modules\Gamification\Unit\Entities\UserUnit;
use App\Modules\Gamification\Unit\Enums\UserUnitType;
use App\Modules\Gamification\Unit\Events\UnitAssignedToTheUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\Dispatchable;

class UnitAssignment
{
    use Dispatchable;

    public function handle(GamificationEvent $gamificationEvent)
    {
        $currentEvent = $this->getEvent(get_class($gamificationEvent));
        if (! $currentEvent) {
            return;
        }

        $assignmentConditions = $this->getAssignmentConditionsForCurrentEvent($currentEvent);

        foreach ($assignmentConditions as $assignmentCondition) {
            if ($this->eventIsAntiAction($gamificationEvent)) {
                $this->retrievingUnitFromTheUser($gamificationEvent, $currentEvent, $assignmentCondition);

                continue;
            }

            if ($this->unitAlreadyGivenToTheUser($gamificationEvent, $currentEvent, $assignmentCondition)
                || $this->isRejectByRequireCondition($gamificationEvent, $assignmentCondition)) {
                continue;
            }

            $this->giveUnitToTheUser($gamificationEvent, $currentEvent, $assignmentCondition);
        }
    }

    private function isRejectByRequireCondition(GamificationEvent $gamificationEvent, UnitAssignmentCondition $assignmentCondition): bool
    {
        $requiredConditions = $gamificationEvent::requiredConditions();
        $conditions = $assignmentCondition->condition;
        if (! $conditions || empty($conditions)) {
            return false;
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
                return true;
            }
        }

        return false;
    }

    private function eventIsAntiAction(GamificationEvent $gamificationEvent): bool
    {
        return isset($gamificationEvent::requiredConditions()['antiAction']);
    }

    private function getAntiAction(GamificationEvent $gamificationEvent): string
    {
        return $gamificationEvent::requiredConditions()['antiAction'];
    }

    private function unitAlreadyGivenToTheUser(GamificationEvent $gamificationEvent, Event $currentEvent, UnitAssignmentCondition $assignmentCondition): bool
    {
        $entityVarName = $gamificationEvent::entityVarName();
        $userIdColumn = $assignmentCondition->user_id_column;
        [$tableName, $column] = explode('.', $userIdColumn);
        $properties = $currentEvent->payload['properties'] ?? [];
        $varName = $properties[$tableName];

        return UserUnit::query()
            ->where('event_id', '=', $currentEvent->id)
            ->where('to_id', '=', $gamificationEvent->$varName->$column)
            ->where('unit_id', '=', $assignmentCondition->unit_id)
            ->where('entity_type', '=', get_class($gamificationEvent->$entityVarName))
            ->where('entity_id', '=', $gamificationEvent->$entityVarName->id)
            ->where('functor_id', '=', $gamificationEvent->user->id)
            ->exists();
    }

    private function giveUnitToTheUser(GamificationEvent $gamificationEvent, Event $currentEvent, UnitAssignmentCondition $assignmentCondition): void
    {
        $entityVarName = $gamificationEvent::entityVarName();
        $userIdColumn = $assignmentCondition->user_id_column;
        [$tableName, $column] = explode('.', $userIdColumn);
        $properties = $currentEvent->payload['properties'] ?? [];
        $varName = $properties[$tableName];

        $userUnit = new UserUnit;
        $userUnit->event_id = $currentEvent->id;
        $userUnit->functor_id = $gamificationEvent->user->id;
        $userUnit->type = UserUnitType::EARN;
        $userUnit->to_id = $gamificationEvent->$varName->$column;
        $userUnit->unit_id = $assignmentCondition->unit_id;
        $userUnit->count = $assignmentCondition->count;
        $userUnit->entity_type = get_class($gamificationEvent->$entityVarName);
        $userUnit->entity_id = $gamificationEvent->$entityVarName->id;
        $userUnit->payload = ['description' => $gamificationEvent::toPersian()];
        $userUnit->save();

        event(new UnitAssignedToTheUser($userUnit, $gamificationEvent->user));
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

    private function getEvent($gamificationEventName): null|Event
    {
        return Event::query()
            ->where('event', '=', $gamificationEventName)
            ->first();
    }

    private function retrievingUnitFromTheUser(GamificationEvent $gamificationEvent, Event $currentEvent, UnitAssignmentCondition $assignmentCondition): void
    {
        if (! class_exists(($antiAction = $this->getAntiAction($gamificationEvent)))) {
            return;
        }
        $antiEvent = $this->getEvent($antiAction);
        $entityVarName = $gamificationEvent::entityVarName();
        $userIdColumn = $assignmentCondition->user_id_column;
        [$tableName, $column] = explode('.', $userIdColumn);
        $properties = $currentEvent->payload['properties'] ?? [];
        $varName = $properties[$tableName];

        UserUnit::query()
            ->where('type', '=', UserUnitType::EARN->value)
            ->whereNull('from_id')
            ->where('to_id', '=', $gamificationEvent->$varName->$column)
            ->where('unit_id', '=', $assignmentCondition->unit_id)
            ->where('event_id', '=', $antiEvent->getKey())
            ->where('entity_type', '=', get_class($gamificationEvent->$entityVarName))
            ->where('entity_id', '=', $gamificationEvent->$entityVarName->id)
            ->where('functor_id', '=', $gamificationEvent->user->id)
            ->delete();
    }
}
