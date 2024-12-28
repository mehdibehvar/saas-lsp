<?php

namespace App\Modules\Gamification\Unit\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\General\Services\BusinessEvent\EventUtility;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\Platform\Event\Entities\Event;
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

    public function handle(BusinessEvent $gamificationEvent): void
    {
        $currentEvent = EventUtility::getEvent(get_class($gamificationEvent));
        if (!$currentEvent) {
            return;
        }

        if (!EventUtility::validateEntityVarName($gamificationEvent)) {
            return;
        }

        $antiAction = ActionConditions::getEventFallbackAction($gamificationEvent);
        if (null !== $antiAction) {
            $this->retrievingUnitFromTheUser($gamificationEvent);
            return;
        }

        $assignmentConditions = $this->getAssignmentConditionsForCurrentEvent($currentEvent);

        foreach ($assignmentConditions as $assignmentCondition) {
            $targetUsers = TargetUsers::resolveTargetUsers(
                $gamificationEvent,
                $assignmentCondition->user_id_column
            );

            if ($targetUsers->isEmpty()) {
                continue;
            }

            if (! ActionConditions::checkEventConditions($gamificationEvent, $assignmentCondition->condition)) {
                continue;
            }

            foreach ($targetUsers as $targetUser) {
                if ($this->unitAlreadyGivenToTheUser(
                    $gamificationEvent,
                    $currentEvent,
                    $assignmentCondition,
                    $targetUser
                )) {
                    continue;
                }

                $this->giveUnitToTheUser(
                    $gamificationEvent,
                    $currentEvent,
                    $assignmentCondition,
                    $targetUser
                );
            }
        }
    }

    private function unitAlreadyGivenToTheUser(
        BusinessEvent           $gamificationEvent,
        Event                   $currentEvent,
        UnitAssignmentCondition $assignmentCondition,
        User                    $targetUser
    ): bool {
        $entityVarName = $gamificationEvent::entityVarName();
        $user = EventUtility::getActor($gamificationEvent);

        return UserUnit::query()
            ->where('event_id', '=', $currentEvent->id)
            ->where('to_id', '=', $targetUser->id)
            ->where('unit_id', '=', $assignmentCondition->unit_id)
            ->where('entity_type', '=', $gamificationEvent->$entityVarName->getMorphClass())
            ->where('entity_id', '=', $gamificationEvent->$entityVarName->id)
            ->where('actor_id', '=', $user?->id)
            ->exists();
    }

    private function giveUnitToTheUser(
        BusinessEvent           $gamificationEvent,
        Event                   $currentEvent,
        UnitAssignmentCondition $assignmentCondition,
        User                    $targetUser
    ): void {
        $entityVarName = $gamificationEvent::entityVarName();
        $user = EventUtility::getActor($gamificationEvent);

        $userUnit = new UserUnit;
        $userUnit->event_id = $currentEvent->id;
        $userUnit->actor_id = $user?->id;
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
        $antiAction = ActionConditions::getEventFallbackAction($gamificationEvent);
        if (null === $antiAction) {
            Log::error(
                "UnitAssignment handler tried to retrieving unit but failed because the antiAction is invalid. \n
                antiAction value is:$antiAction on Event $gamificationEventClass",
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 15)
            );

            return false;
        }
        $antiEvent = EventUtility::getEvent($antiAction->event);
        $entityVarName = $gamificationEvent::entityVarName();

        return (bool)UserUnit::query()
            ->where('type', '=', UserUnitType::EARN->value)
            ->whereNull('from_id')
            ->where('event_id', '=', $antiEvent->getKey())
            ->where('entity_type', '=', $gamificationEvent->$entityVarName->getMorphClass())
            ->where('entity_id', '=', $gamificationEvent->$entityVarName->id)
            ->delete();
    }
}
