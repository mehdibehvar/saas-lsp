<?php

namespace App\Core\BPMS\Shared\Listeners;

use BPM\Shared\Entities\Task;
use App\Core\BPMS\Shared\Enums\WorkflowStateEventType;

class ActionDispatcher
{
    public static function Run(Task $task, WorkflowStateEventType $workflowStateEventType)
    {
        (new ($workflowStateEventType->jobClass()))::dispatch($task);
    }
}
