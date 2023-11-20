<?php

namespace App\Core\BPMS\Actions;

use App\Core\AutoAction\Contracts\Action;
use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Services\TaskDispatcher\AutomaticTaskDispatcher;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use Illuminate\Database\Eloquent\Model;

class CreateTask implements Action
{
    public function handle(BusinessEvent $event, ?Model $actionEntity = null): void
    {
        if (!$actionEntity instanceof WorkflowState) {
            return;
        }
        $eventEntity = BusinessEventUtil::getEntity($event);
        $actor = BusinessEventUtil::getActor($event);
        if (is_null($actor)) {
            return;
        }
        $data = (new TaskDTO($actor->mobile, $actor->display_name))
            ->setState($actionEntity->id)
            ->setUserId($actor->id)
            ->setEmail($actor->email)
            ->setEntityType($eventEntity?->getMorphClass())
            ->setEntityId($eventEntity?->getKey());
        $task = new Task;
        $task->prepareTask($actionEntity->workflow, $data)->save();

        event(new CreatedTask($task, $actor));
        AutomaticTaskDispatcher::dispatch($task);
    }
}
