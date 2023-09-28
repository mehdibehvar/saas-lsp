<?php

namespace App\Core\BPMS\Actions;

use App\Core\AutoAction\Contracts\Action;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Events\ChangedTaskWorkflowState;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use Illuminate\Database\Eloquent\Model;

class CreateTask implements Action
{
    public function handle(BusinessEvent $event, ?Model $actionEntity = null)
    {
        if (!$actionEntity instanceof WorkflowState) {
            return;
        }
        $eventEntity = BusinessEventUtil::getEntity($event);

        $task = new Task;
        $task->workflow_id = $actionEntity->workflow_id;
        $task->state_id = $actionEntity->id;
        $task->user_id = $event->user->id;
        $task->mobile = $event->user->mobile;
        $task->email = $event->user->email;
        $task->full_name = $event->user->display_name;
        $task->entity_type = $eventEntity?->getMorphClass();
        $task->entity_id = $eventEntity?->getKey();
        $task->current_state_position = $actionEntity->position;
        $task->save();

        event(new ChangedTaskWorkflowState($task, $actionEntity, $event->user));
    }
}
