<?php

namespace App\Core\BPMS\Observers;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Events\FollowupCreated;

class FollowupObserver
{
    public function created(Followup $followup)
    {
        $task = $followup->task;
        $task->state_id = $followup->next_state_id;
        $task->current_state_position = $followup->nextState?->position ?? $task->current_state_position;
        $task->followup_count = $task->followups()->count();
        if ($followup->success_probability) {
            $task->current_success_probability = $followup->success_probability;
        }
        if ($followup->next_followup_date) {
            $task->last_followup_date = now();
            $task->next_followup_date = $followup->next_followup_date;
        }
        $task->save();

        event(new FollowupCreated($followup, $task, $followup->creator));
    }
}
