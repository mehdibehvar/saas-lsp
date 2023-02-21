<?php

namespace App\Modules\Gamification\Unit\Listeners;

use App\Core\Event\Entities\Event;
use App\Modules\Gamification\Shared\Contract\GamificationEvent;
use App\Modules\Gamification\Shared\Utilities\GamificationEventUtil;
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
        $currentEvent = GamificationEventUtil::getEvent(get_class($gamificationEvent));
        if (! $currentEvent) {
            return;
        }

        if (GamificationEventUtil::isAntiAction($gamificationEvent)) {
            return $this->retrievingUnitFromTheUser($gamificationEvent);
        }

        $assignmentConditions = $this->getAssignmentConditionsForCurrentEvent($currentEvent);

        foreach ($assignmentConditions as $assignmentCondition) {
            if ($this->unitAlreadyGivenToTheUser($gamificationEvent, $currentEvent, $assignmentCondition)
                || ! GamificationEventUtil::areRequireConditionTrue($gamificationEvent, $assignmentCondition)) {
                continue;
            }

            $this->giveUnitToTheUser($gamificationEvent, $currentEvent, $assignmentCondition);
        }
    }

    private function unitAlreadyGivenToTheUser(GamificationEvent $gamificationEvent, Event $currentEvent, UnitAssignmentCondition $assignmentCondition): bool
    {
        $entityVarName = $gamificationEvent::entityVarName();

        return UserUnit::query()
            ->where('event_id', '=', $currentEvent->id)
            ->where('to_id', '=', GamificationEventUtil::getTargetUserId($gamificationEvent, $currentEvent, $assignmentCondition))
            ->where('unit_id', '=', $assignmentCondition->unit_id)
            ->where('entity_type', '=', get_class($gamificationEvent->$entityVarName))
            ->where('entity_id', '=', $gamificationEvent->$entityVarName->id)
            ->where('actor_id', '=', $gamificationEvent->user->id)
            ->exists();
    }

    private function giveUnitToTheUser(GamificationEvent $gamificationEvent, Event $currentEvent, UnitAssignmentCondition $assignmentCondition): void
    {
        $entityVarName = $gamificationEvent::entityVarName();

        $userUnit = new UserUnit;
        $userUnit->event_id = $currentEvent->id;
        $userUnit->actor_id = $gamificationEvent->user->id;
        $userUnit->type = UserUnitType::EARN;
        $userUnit->to_id = GamificationEventUtil::getTargetUserId($gamificationEvent, $currentEvent, $assignmentCondition);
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

    private function retrievingUnitFromTheUser(GamificationEvent $gamificationEvent): void
    {
        if (! class_exists(($antiAction = GamificationEventUtil::getAntiAction($gamificationEvent)))) {
            return;
        }
        $antiEvent = GamificationEventUtil::getEvent($antiAction);
        $entityVarName = $gamificationEvent::entityVarName();

        UserUnit::query()
            ->where('type', '=', UserUnitType::EARN->value)
            ->whereNull('from_id')
            ->where('event_id', '=', $antiEvent->getKey())
            ->where('entity_type', '=', get_class($gamificationEvent->$entityVarName))
            ->where('entity_id', '=', $gamificationEvent->$entityVarName->id)
            ->delete();
    }
}
