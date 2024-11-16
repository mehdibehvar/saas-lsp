<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\Events\DuplicateTaskRequested;
use App\Core\BPMS\Repositories\WorkflowStateRepository;
use Illuminate\Support\Facades\Log;

class UpdateStateTaskDuplicateRequest
{
    public function handle(DuplicateTaskRequested $event): void
    {
        $duplicatedTask      = $event->duplicatedTask;
        $duplicatedTaskState = $duplicatedTask->state;
        // If the task state was not failed or closed, the state of the task should not change.
        if ($duplicatedTaskState->position->isStart() || $duplicatedTaskState->position->isFinalSuccess()) {
            return;
        }

        $stateRepo        = resolve(WorkflowStateRepository::class);
        $firstMiddleState = $stateRepo->firstMiddleState($duplicatedTask->workflow);

        if (null === $firstMiddleState) {
            Log::error(
                "Workflow {$duplicatedTask->workflow->name_en} does not have a middle position state."
            );

            return;
        }
        $duplicatedTask->state_id               = $firstMiddleState->id;
        $duplicatedTask->current_state_position = $firstMiddleState->position;
        $duplicatedTask->save();
    }
}
