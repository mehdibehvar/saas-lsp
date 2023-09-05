<?php

namespace App\Core\BPMS\Observers;

use App\Core\BPMS\Entities\Followup;

class FollowupObserver
{
    public function created(Followup $followup)
    {
        $task = $followup->task;
        $task->followup_count = $task->followups()->count();
        $task->current_success_probability = $followup->success_probability;
        $task->next_followup_date = $followup->next_followup_date;
        $task->last_followup_date = now();
        $task->save();
    }
}
