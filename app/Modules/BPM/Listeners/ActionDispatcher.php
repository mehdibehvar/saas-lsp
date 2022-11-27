<?php

namespace Modules\BPM\Listeners;

use Modules\BPM\Entities\Task;

class ActionDispatcher
{
    public static function Run(Task $task)
    {
        $actions = $task->workflowState()->first()->actions;
        foreach ($actions as $action)
        {
            $action->dispatch();
        }
    }
}
