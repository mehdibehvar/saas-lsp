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

namespace App\Core\BPMS\Services\DistributionTask;

use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Repositories\WorkflowStateRepository;
use App\Core\BPMS\Services\CreateFollowup;
use App\Core\User\Entities\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateTaskOwner
{
    public function __construct(
        private readonly CreateFollowup $createFollowup,
        private readonly WorkflowStateRepository $stateRepository,
    ) {
    }

    public function update(Task $task, User $owner, Carbon $nextFollowupDate): void
    {
        $this->createFollowup->execute(
            $this->getFollowupData($task, $owner, $nextFollowupDate)
        );

        $this->updateTask($owner, $task, $nextFollowupDate);
    }

    private function getFollowupData(
        Task $task,
        User $owner,
        Carbon $nextFollowupDate
    ): FollowupDTO {
        $followupData         = new FollowupDTO($task, FollowupType::Dispatch);
        $followupData->result = $this->preferredTimeToCallMessage($task) . ' '
            . trans('bpms::dispatcher.dispatched', [
                'owner' => $owner->full_name,
            ]);
        $followupData->nextFollowupDate = $nextFollowupDate;
        $followupData->referToId        = $owner->id;

        return $followupData;
    }

    private function updateTask(
        User $owner,
        Task $task,
        Carbon $nextFollowupDate
    ): void {
        $state = $this->getState($task);
        // Lock the task for updating
        DB::transaction(function () use ($task, $owner, $nextFollowupDate, $state) {
            $task = Task::query()->where('id', '=', $task->id)->lockForUpdate()->first();

            $task->state_id               = $state->id       ?? $task->state_id;
            $task->current_state_position = $state->position ?? $task->current_state_position;
            $task->owner_id               = $owner->id;
            $task->next_followup_date     = $nextFollowupDate;
            $task->save();
        });
    }

    private function preferredTimeToCallMessage(Task $task): string
    {
        $preferredTimeToCall = $this->getPreferredTimeToCall($task);
        if (empty($preferredTimeToCall)) {
            return $preferredTimeToCall;
        }
        $preferredTimeToCall = str_replace('-', ' الی ', $preferredTimeToCall);

        return trans('bpms::dispatcher.preferred_time_to_call', [
            'time' => $preferredTimeToCall,
        ]);
    }

    private function getPreferredTimeToCall(Task $task): string
    {
        if (empty($task->payload->timeToCall)) {
            return '';
        }

        if ($task->workflow->isTimeToCallOutOfRange($task->payload->timeToCall)) {
            return '';
        }

        return $task->payload->timeToCall;
    }

    private function getState(Task $task): WorkflowState
    {
        $state = $task->state;
        if (null === $state) {
            $state = $this->stateRepository->firstStartState($task->workflow);
        }
        if ($state->position->isFinalFailed()) {
            $state = $this->stateRepository->firstMiddleState($task->workflow);
        }

        if (null === $state) {
            Log::error("Workflow {$task->workflow->name_en} does not have a start position state.");
        }

        return $state;
    }
}
