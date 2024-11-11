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

namespace App\Core\BPMS\Services\TaskOwnerUpdater;

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Repositories\WorkflowStateRepository;
use App\Core\BPMS\Services\CreateFollowup;
use Illuminate\Support\Facades\DB;

class UpdateTaskOwner
{
    public function __construct(
        private readonly CreateFollowup $createFollowup,
        private readonly WorkflowStateRepository $stateRepository,
    ) {
    }

    public function update(UpdateTaskOwnerDTO $updateData): void
    {
        $this->createFollowup->execute(
            $this->getFollowupData($updateData)
        );

        $this->updateTask($updateData);
    }

    private function getFollowupData(UpdateTaskOwnerDTO $updateData): FollowupDTO
    {
        $followupData                   = new FollowupDTO($updateData->task, $updateData->followupType);
        $followupData->result           = $updateData->description;
        $followupData->nextFollowupDate = $updateData->nextFollowupDate
            ?? $updateData->task->next_followup_date;
        $followupData->referToId = $updateData->owner->id;
        $followupData->creatorId = $updateData->updater?->id;

        return $followupData;
    }

    private function updateTask(UpdateTaskOwnerDTO $updateData): void
    {
        // Lock the task for updating
        DB::transaction(function () use ($updateData): void {
            $state = $this->getState($updateData->task);

            /** @var Task $task */
            $task = Task::query()
                ->where('id', '=', $updateData->task->id)
                ->lockForUpdate()
                ->first()
            ;

            if (null === $task) {
                throw OwnerUpdaterException::TaskNotBeenLocked();
            }

            $task->state_id               = $state->id       ?? $task->state_id;
            $task->current_state_position = $state->position ?? $task->current_state_position;
            $task->owner_id               = $updateData->owner->id;
            $task->next_followup_date     = $updateData->nextFollowupDate ?? $updateData->task->next_followup_date;
            $task->pinned                 = $updateData->pinned;
            $task->save();
        });
    }

    private function getState(Task $task): WorkflowState
    {
        $state = $task->state ?? $this->stateRepository->firstStartState($task->workflow);

        if (null === $state) {
            throw OwnerUpdaterException::workflowDoesNotHaveStartState($task->workflow);
        }

        if ($state->position->isFinalFailed()) {
            $state = $this->stateRepository->firstMiddleState($task->workflow);
            if (null === $state) {
                throw OwnerUpdaterException::workflowDoesNotHaveMiddleState($task->workflow);
            }
        }

        return $state;
    }
}
