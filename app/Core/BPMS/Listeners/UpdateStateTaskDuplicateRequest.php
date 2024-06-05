<?php

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Events\DuplicateTaskRequested;
use App\Core\BPMS\Repositories\WorkflowStateRepository;
use Illuminate\Support\Facades\Log;

class UpdateStateTaskDuplicateRequest
{
    public function handle(DuplicateTaskRequested $event): void
    {
        $duplicatedTask = $event->duplicatedTask;
        $duplicatedTaskState = $duplicatedTask->state;
        // If the task state was not failed or closed, the state of the task should not change.
        if (!$duplicatedTaskState->position->isFinalFailed()) {
            return;
        }

        $stateRepo = resolve(WorkflowStateRepository::class);
        $firstMiddleState = $stateRepo->firstMiddleState($duplicatedTask->workflow);

        if (null === $firstMiddleState) {
            Log::error("Workflow {$duplicatedTask->workflow->name_en} does not have a middle position state.");
            return;
        }
        $duplicatedTask->state_id = $firstMiddleState->id;
        $duplicatedTask->current_state_position = $firstMiddleState->position;
        $duplicatedTask->save();
    }
}
