<?php

namespace App\Core\BPMS\Observers;

use App\Core\BPMS\Entities\Task;

class TaskObserver
{
    public function deleted(Task $task): void
    {
        $task->coupons()->delete();
        $task->followups()->delete();
    }
}
