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

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Events\DuplicateTaskRequested;
use App\Core\BPMS\Repositories\WorkflowStateRepository;
use App\Core\BPMS\Services\CreateFollowup;
use Illuminate\Support\Facades\Log;

class RetargetDuplicatedTask
{
    public function __construct(
        private readonly CreateFollowup          $createFollowup,
        private readonly WorkflowStateRepository $stateRepository,
    ) {
    }

    public function handle(DuplicateTaskRequested $event): void
    {
        $duplicatedTask      = $event->duplicatedTask;
        $duplicatedTaskState = $duplicatedTask->state;

        // If the task state was not failed or closed, the state of the task should not change.
        if ($duplicatedTaskState->position->isStart() || $duplicatedTaskState->position->isFinalSuccess()) {
            return;
        }

        $firstMiddleState = $this->stateRepository
            ->firstMiddleState($duplicatedTask->workflow);

        if (null === $firstMiddleState) {
            Log::error(
                "Workflow {$duplicatedTask->workflow->name_en} does not have a middle position state."
            );

            return;
        }

        $this->createRetargetingFollowup($event, $firstMiddleState);
        $this->updateTaskState($duplicatedTask, $firstMiddleState);
    }

    private function updateTaskState(Task $duplicatedTask, WorkflowState $firstMiddleState): void
    {
        $duplicatedTask->state_id = $firstMiddleState->id;
        $duplicatedTask->current_state_position = $firstMiddleState->position;
        $duplicatedTask->save();
    }

    private function createRetargetingFollowup(
        DuplicateTaskRequested $event,
        WorkflowState $firstMiddleState
    ): Followup {
        $followupData = new FollowupDTO(
            $event->duplicatedTask,
            FollowupType::Retargeting
        );
        $followupData->stateId = $firstMiddleState->id;
        $followupData->result = trans(
            'bpms::followup-messages.retargeting_message',
            [
                'state' => $firstMiddleState->name_fa
            ]
        );

        return $this->createFollowup->execute($followupData);
    }
}
