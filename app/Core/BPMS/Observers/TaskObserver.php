<?php

namespace App\Core\BPMS\Observers;

use App\Core\BPMS\Entities\Task;

class TaskObserver
{
    public function saving(Task $task): void
    {
        if ($task->state->position->isFinal()) {
            $task->finalized_at ??= now();
            return;
        }

        if (!empty($task->finalized_at)) {
            $task->finalized_at = null;
            return;
        }
    }

    public function deleted(Task $task): void
    {
        $task->coupons()->delete();
        $task->followups()->delete();
    }
}
