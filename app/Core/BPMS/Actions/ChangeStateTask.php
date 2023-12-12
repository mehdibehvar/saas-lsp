<?php

namespace App\Core\BPMS\Actions;

use App\Core\AutoAction\Contracts\Action;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Events\ChangedTaskWorkflowState;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use Illuminate\Database\Eloquent\Model;

class ChangeStateTask implements Action
{
    public function handle(BusinessEvent $event, ?Model $actionEntity = null)
    {
        if (!$actionEntity instanceof WorkflowState) {
            return;
        }

        $eventEntity = BusinessEventUtil::getEntity($event);
        $actor = BusinessEventUtil::getActor($event);
        /** @var null|Task $task */
        $task = Task::query()
            ->where('workflow_id', '=', $actionEntity->workflow_id)
            ->where('user_id', '=', $actor?->id)
            ->where('entity_type', '=', $eventEntity?->getMorphClass())
            ->where('entity_type', '=', $eventEntity?->getKey())
            ->first();
        if (!$task) {
            return;
        }

        $task->state_id = $actionEntity->id;
        $task->current_state_position = $actionEntity->position;
        $task->save();

        event(new ChangedTaskWorkflowState($task, $actionEntity->workflow, $actionEntity, $actor));
    }
}
