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

namespace App\Core\BPMS\Services\TaskManager;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use Illuminate\Support\Carbon;

class TaskManager
{
    public function __construct(
        private Task $task,
        private readonly Carbon $carbon
    ) {
    }

    public function prepare(Workflow $workflow, TaskDTO $taskData): Task
    {
        $state = null;
        if (null !== $taskData->stateId) {
            /** @var null|WorkflowState $state */
            $state = WorkflowState::query()->find($taskData->stateId);
        }

        $changedVariables = $taskData->variableValues ?? [];
        /*
         * We need values that are not sent in the request not to be removed
         *
         * Otherwise, the items that have not changed will not be found
         * We need to put the changed variables in the second parameter
         */
        $variablesThatHaveNotChanged = !empty($this->task->variable_values)
            ? array_diff($this->task->variable_values, $changedVariables) : [];

        $this->task->workflow_id            = $workflow->id;
        $this->task->created_by             = $taskData->creatorId;
        $this->task->entity_type            = $taskData->entityType;
        $this->task->entity_id              = $taskData->entityType ? $taskData->entityId : null;
        $this->task->owner_id               = $taskData->owner;
        $this->task->state_id               = $state->id                     ?? $workflow->defaultState()?->id;
        $this->task->current_state_position = $state->position ?? StatePosition::Start;
        $this->task->user_id                = $taskData->userId;
        $this->task->full_name              = $taskData->fullName;
        $this->task->mobile                 = $taskData->mobile;
        $this->task->email                  = $taskData->email;
        $this->task->description            = $taskData->description;
        $this->task->priority               = $taskData->priority;
        /*
         * We need to put the changed variables in the second parameter
         * Otherwise, the previous value of the variable will be stored
         */
        $this->task->variable_values    = array_merge($variablesThatHaveNotChanged, $changedVariables);
        $this->task->next_followup_date = $taskData->nextFollowupDate;
        $this->task->must_done_at ??= $this->carbon->now()->addSeconds($workflow->max_duration);
        $this->task->payload                = !empty($taskData->payload) ? $taskData->payload : $this->task->payload;
        $this->task->failure_reason_id      = $taskData->failureReasonId ?? $this->task->failure_reason_id;
        $this->task->payment_id             = $taskData->paymentId ?? $this->task->payment_id;
        $this->task->paid_at                = $taskData->paidAt ?? $this->task->paid_at;
        $this->task->income                 = $taskData->income ?? $this->task->income;
        $this->task->seconds_to_done        = $taskData->secondsToDone ?? $this->task->seconds_to_done;
        $this->task->current_state_position = $taskData->currentSuccessProbability ?? $this->task->current_state_position;
        $this->task->last_followup_date     = $taskData->lastFollowupDate ?? $this->task->last_followup_date;
        $this->task->finalized_at           = $taskData->finalizedAt ?? $this->task->finalized_at;
        $this->task->updated_at             = $taskData->updatedAt ?? $this->carbon->now();
        $this->task->created_at             = $taskData->createdAt ?? ($this->created_at ?? $this->carbon->now());

        return $this->task;
    }

    public function customToArray(): array
    {
        return [
            'full_name'          => $this->task->full_name,
            'mobile'             => $this->task->mobile,
            'email'              => $this->task->email,
            'entity_title'       => $this->task->entity_title,
            'variable_values'    => $this->task->variable_values,
            'payload'            => $this->task->payload,
            'state'              => $this->task->state->name_fa,
            'owner'              => $this->task->owner?->display_name,
            'next_followup_date' => nice_date($this->task->next_followup_date, 'Y-m-d H:i:s'),
            'priority'           => $this->task->priority->toPersian(),
        ];
    }
}
