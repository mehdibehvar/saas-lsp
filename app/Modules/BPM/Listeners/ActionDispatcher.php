<?php

namespace Modules\BPM\Listeners;

use Modules\BPM\Entities\Task;
use Modules\BPM\Enums\WorkflowStateEventType;

class ActionDispatcher
{
    public static function Run(Task $task, WorkflowStateEventType $workflowStateEventType)
    {
        (new ($workflowStateEventType->jobClass()))::dispatch($task);
    }
}
