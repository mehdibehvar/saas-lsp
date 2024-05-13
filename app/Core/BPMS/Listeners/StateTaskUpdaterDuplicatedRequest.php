<?php

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Events\DuplicateTaskRequested;
use Illuminate\Support\Facades\Log;

class StateTaskUpdaterDuplicatedRequest
{
    public function handle(DuplicateTaskRequested $event): void
    {
        $duplicatedTask = $event->duplicatedTask;
        $duplicatedTaskState = $duplicatedTask->state;
        // If the task state was not failed or closed, the state of the task should not change.
        if (!$duplicatedTaskState->position->isFinalFailed()) {
            return;
        }

        $firstWorkflowMiddleState = $duplicatedTask->workflow->states
            ->where('position', '=', StatePosition::Middle)
            ->sortBy('id')
            ->first();

        if (null === $firstWorkflowMiddleState) {
            Log::error("Workflow {$duplicatedTask->workflow->name_en} does not have a middle position state.");
            return;
        }
        $duplicatedTask->state_id = $firstWorkflowMiddleState->id;
        $duplicatedTask->current_state_position = $firstWorkflowMiddleState->position;
        $duplicatedTask->save();
    }
}
