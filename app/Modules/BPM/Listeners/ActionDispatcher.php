<?php

namespace App\Modules\BPM\Listeners;

use App\Modules\BPM\Entities\Task;
use App\Modules\BPM\Enums\WorkflowStateEventType;

class ActionDispatcher
{
    public static function Run(Task $task, WorkflowStateEventType $workflowStateEventType)
    {
        (new ($workflowStateEventType->jobClass()))::dispatch($task);
    }
}
