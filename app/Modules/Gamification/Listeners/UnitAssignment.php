<?php

namespace App\Modules\Gamification\Listeners;

use App\Core\Event\Entities\Event;
use App\Modules\Gamification\Contract\GamificationEvent;
use App\Modules\Gamification\Entities\UnitAssignmentCondition;
use App\Modules\Gamification\Entities\UserUnit;
use App\Modules\Gamification\Enums\UserUnitType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Bus\Dispatchable;

class UnitAssignment
{
    use Dispatchable;

    public function handle(GamificationEvent $event)
    {
        $eventObj = Event::query()
            ->where('event', '=', get_class($event))
            ->first();

        $assignmentConditions = UnitAssignmentCondition::query()
            ->whereHas('event', function (Builder $query) use ($eventObj) {
                $query->where('id', '=', $eventObj->id);
            })
            ->orderByDesc('priority')
            ->get();

        foreach ($assignmentConditions as $assignmentCondition) {
            $entityVarName = $event::entityVarName();
            $userIdColumn = $assignmentCondition->user_id_column;
            [$tableName, $column] = explode('.', $userIdColumn);
            $properties = $eventObj->payload['properties'] ?? [];
            $varName = $properties[$tableName];

            if (UserUnit::query()
                ->where('event_id', '=', $eventObj->id)
                ->where('to_id', '=', $event->$varName->$column)
                ->where('unit_id', '=', $assignmentCondition->unit_id)
                ->where('entity_type', '=', get_class($event->$entityVarName))
                ->where('entity_id', '=', $event->$entityVarName->id)
                ->exists()) {
                continue;
            }

            if (($condition = $assignmentCondition->condition) && ! empty($condition)) {
                $requiredConditions = $event::requiredConditions();
                if ($this->isRejectInSituation($event, $requiredConditions, $condition)) {
                    continue;
                }
            }

            $userUnit = new UserUnit;
            $userUnit->event_id = $eventObj->id;
            $userUnit->type = UserUnitType::EARN;
            $userUnit->to_id = $event->$varName->$column;
            $userUnit->unit_id = $assignmentCondition->unit_id;
            $userUnit->count = $assignmentCondition->count;
            $userUnit->entity_type = get_class($event->$entityVarName);
            $userUnit->entity_id = $event->$entityVarName->id;
            $userUnit->payload = ['description' => $event::toPersian()];
            $userUnit->save();
        }
    }

    private function isRejectInSituation(GamificationEvent $event, array $requiredConditions, $condition): bool
    {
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
}
