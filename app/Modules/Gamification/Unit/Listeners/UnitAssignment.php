<?php

namespace App\Modules\Gamification\Unit\Listeners;

use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Gamification\Unit\Entities\UnitAssignmentCondition;
use App\Modules\Gamification\Unit\Entities\UserUnit;
use App\Modules\Gamification\Unit\Enums\UserUnitType;
use App\Modules\Gamification\Unit\Events\UnitAssignedToTheUser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;

class UnitAssignment implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function handle(BusinessEvent $gamificationEvent)
    {
        $currentEvent = BusinessEventUtil::getEvent(get_class($gamificationEvent));
        if (!$currentEvent) {
            return;
        }

        if (BusinessEventUtil::isAntiAction($gamificationEvent)) {
            return $this->retrievingUnitFromTheUser($gamificationEvent);
        }

        $assignmentConditions = $this->getAssignmentConditionsForCurrentEvent($currentEvent);

        foreach ($assignmentConditions as $assignmentCondition) {
            $targetUser = BusinessEventUtil::getTargetUser($gamificationEvent, $currentEvent, $assignmentCondition->user_id_column);
            if (!$targetUser) {
                continue;
            }

            $positions = $assignmentCondition->unit->access_for['positions'] ?? [];
            if (!BusinessEventUtil::userPositionIsValid($targetUser, $positions)) {
                continue;
            }

            if ($this->unitAlreadyGivenToTheUser($gamificationEvent, $currentEvent, $assignmentCondition, $targetUser)) {
                continue;
            }

            if (!BusinessEventUtil::areRequireConditionTrue($gamificationEvent, $assignmentCondition->condition)) {
                continue;
            }

            $this->giveUnitToTheUser($gamificationEvent, $currentEvent, $assignmentCondition, $targetUser);
        }
    }

    private function unitAlreadyGivenToTheUser(BusinessEvent $gamificationEvent, Event $currentEvent, UnitAssignmentCondition $assignmentCondition, User $targetUser): bool
    {
        $entityVarName = $gamificationEvent::entityVarName();

        return UserUnit::query()
            ->where('event_id', '=', $currentEvent->id)
            ->where('to_id', '=', $targetUser->id)
            ->where('unit_id', '=', $assignmentCondition->unit_id)
            ->where('entity_type', '=', $gamificationEvent->$entityVarName->getMorphClass())
            ->where('entity_id', '=', $gamificationEvent->$entityVarName->id)
            ->where('actor_id', '=', $gamificationEvent->user->id)
            ->exists();
    }

    private function giveUnitToTheUser(BusinessEvent $gamificationEvent, Event $currentEvent, UnitAssignmentCondition $assignmentCondition, User $targetUser): void
    {
        $entityVarName = $gamificationEvent::entityVarName();

        $userUnit = new UserUnit;
        $userUnit->event_id = $currentEvent->id;
        $userUnit->actor_id = $gamificationEvent->user->id;
        $userUnit->type = UserUnitType::EARN;
        $userUnit->to_id = $targetUser->id;
        $userUnit->unit_id = $assignmentCondition->unit_id;
        $userUnit->count = $assignmentCondition->count;
        $userUnit->entity_type = $gamificationEvent->$entityVarName->getMorphClass();
        $userUnit->entity_id = $gamificationEvent->$entityVarName->id;
        $userUnit->payload = ['description' => $gamificationEvent::toPersian()];
        $userUnit->save();

        event(new UnitAssignedToTheUser($userUnit, $gamificationEvent->user));
    }

    private function getAssignmentConditionsForCurrentEvent(Event $currentEvent): array|Collection
    {
        return UnitAssignmentCondition::query()
            ->with('unit')
            ->whereHas('event', function (Builder $query) use ($currentEvent) {
                $query->where('id', '=', $currentEvent->id);
            })
            ->whereHas('unit', function (Builder $query) {
                $query->where('is_active', '=', 1);
            })
            ->orderByDesc('priority')
            ->get();
    }

    private function retrievingUnitFromTheUser(BusinessEvent $gamificationEvent): bool
    {
        $gamificationEventClass = class_basename($gamificationEvent);

        if (!class_exists(($antiAction = BusinessEventUtil::getAntiAction($gamificationEvent)))) {
            Log::error(
                "UnitAssignment handler tried to retrieving unit but failed because the antiAction is invalid. \n
                antiAction value is:$antiAction on Event $gamificationEventClass",
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 15)
            );

            return false;
        }
        $antiEvent = BusinessEventUtil::getEvent($antiAction);
        $entityVarName = $gamificationEvent::entityVarName();
        if (is_null($gamificationEvent->$entityVarName)) {
            // When the varName is invalid or null.
            Log::error(
                "UnitAssignment handler tried to retrieving unit but failed because the varName is invalid. \n
                varName value is:$entityVarName on Event $gamificationEventClass",
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 15)
            );

            return false;
        }

        return (bool)UserUnit::query()
            ->where('type', '=', UserUnitType::EARN->value)
            ->whereNull('from_id')
            ->where('event_id', '=', $antiEvent->getKey())
            ->where('entity_type', '=', $gamificationEvent->$entityVarName->getMorphClass())
            ->where('entity_id', '=', $gamificationEvent->$entityVarName->id)
            ->delete();
    }
}
