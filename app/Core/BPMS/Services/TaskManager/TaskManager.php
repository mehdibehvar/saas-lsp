<?php

declare(strict_types=1);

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
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Services\TaskImporter\TaskImporterDTO;
use App\Core\BPMS\Services\TaskImporter\TaskImporterState;
use App\Core\General\Contracts\EntityValidator;
use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;
use Illuminate\Support\Carbon;

class TaskManager
{
    private const MANUAL_TASK_CREATION_DESCRIPTION = 'این تسک در تاریخ %s توسط %s بصورت دستی ایجاد شد.';
    private const DISTRIBUTED_TASKS_MESSAGE = '%d تسک توزیع گردید.';
    private const STORED_TASKS_MESSAGE = '%d تسک ذخیره شد.';
    private const DUPLICATED_TASKS_MESSAGE = '%d تسک تکراری بود. شناسه ها: %s';
    private const INVALID_TASKS_MESSAGE = '%d تسک حاوی اطلاعات اشتباه بود. شناسه ها: %s';
    private const FAILED_TASKS_MESSAGE = '%d تسک ذخیره نشد. شناسه ها: %s';

    public function __construct(
        private readonly Carbon $carbon
    ) {
    }

    public function buildTaskDTO(EntityValidator $validator, ?User $user, User $currentUser): TaskDTO
    {
        $taskData                 = new TaskDTO(
            $validator->get('full_name'),
            StringUtility::transformMobile((string) $validator->get('mobile'))
        );
        $taskData->email          = $validator->get('email');
        $taskData->userId         = $user?->id;
        $taskData->entityType     = $validator->get('entity_type');
        $taskData->entityId       = $validator->get('entity_id');
        $taskData->variableValues = $validator->get('variable_values');
        $taskData->description    = sprintf(
            self::MANUAL_TASK_CREATION_DESCRIPTION,
            nice_date($this->carbon->now()),
            $currentUser->full_name
        );
        $taskData->stateId          = $validator->get('state');
        $taskData->owner            = $validator->get('owner');
        $taskData->nextFollowupDate = Carbon::parse($validator->get('next_followup_date'));
        $taskData->priority         = TaskPriority::from($validator->get('priority'));
        $taskData->creatorId        = $currentUser->id;

        return $taskData;
    }

    public function buildTaskImporterDTO(EntityValidator $validator, array $rows): TaskImporterDTO
    {
        return (new TaskImporterDTO($rows))
            ->setDispatcherDuration($validator->get('dispatcher_duration'))
            ->setAvailableOwnerIds($validator->get('owners'))
            ->setEntityType($validator->get('entity_type'))
            ->setEntityId($validator->get('entity_id'));
    }

    public function generateImportMessages(TaskImporterState $importerState): array
    {
        $messages = [
            sprintf(self::DISTRIBUTED_TASKS_MESSAGE, $importerState->getDispatchedTasksCount()),
            sprintf(self::STORED_TASKS_MESSAGE, $importerState->getStoredTasksCount()),
        ];

        if ($importerState->getDuplicatedTasksCount() > 0) {
            $messages[] = sprintf(
                self::DUPLICATED_TASKS_MESSAGE,
                $importerState->getDuplicatedTasksCount(),
                $importerState->getImplodedDuplicatedTasksIds()
            );
        }
        if ($importerState->getInvalidTasksCount()) {
            $messages[] = sprintf(
                self::INVALID_TASKS_MESSAGE,
                $importerState->getInvalidTasksCount(),
                $importerState->getImplodedFailedTasksIds()
            );
        }
        if ($importerState->getFailedTasksCount()) {
            $messages[] = sprintf(
                self::FAILED_TASKS_MESSAGE,
                $importerState->getFailedTasksCount(),
                $importerState->getImplodedFailedTasksIds()
            );
        }

        return $messages;
    }

    public function prepare(Workflow $workflow, TaskDTO $taskData, ?Task $task = null): Task
    {
        if (null === $task) {
            $task = new Task();
        }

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
        $variablesThatHaveNotChanged = !empty($task->variable_values)
            ? array_diff($task->variable_values, $changedVariables) : [];

        $task->workflow_id            = $workflow->id;
        $task->created_by             = $taskData->creatorId;
        $task->entity_type            = $taskData->entityType;
        $task->entity_id              = $taskData->entityType ? $taskData->entityId : null;
        $task->owner_id               = $taskData->owner;
        $task->state_id               = $state->id                     ?? $workflow->defaultState()?->id;
        $task->current_state_position = $state->position ?? StatePosition::Start;
        $task->user_id                = $taskData->userId;
        $task->full_name              = $taskData->fullName;
        $task->mobile                 = $taskData->mobile;
        $task->email                  = $taskData->email ?? $task->email;
        $task->description            = $taskData->description;
        $task->priority               = $taskData->priority;
        /*
         * We need to put the changed variables in the second parameter
         * Otherwise, the previous value of the variable will be stored
         */
        $task->variable_values    = array_merge($variablesThatHaveNotChanged, $changedVariables);
        $task->next_followup_date = $taskData->nextFollowupDate;
        $task->must_done_at ??= $this->carbon->now()->addSeconds($workflow->max_duration);
        $task->payload                = !empty($taskData->payload) ? $taskData->payload : $task->payload;
        $task->failure_reason_id      = $taskData->failureReasonId ?? $task->failure_reason_id;
        $task->payment_id             = $taskData->paymentId ?? $task->payment_id;
        $task->paid_at                = $taskData->paidAt ?? $task->paid_at;
        $task->income                 = $taskData->income ?? $task->income;
        $task->seconds_to_done        = $taskData->secondsToDone ?? $task->seconds_to_done;
        $task->current_state_position = $taskData->currentSuccessProbability ?? $task->current_state_position;
        $task->last_followup_date     = $taskData->lastFollowupDate ?? $task->last_followup_date;
        $task->finalized_at           = $taskData->finalizedAt ?? $task->finalized_at;
        $task->updated_at             = $taskData->updatedAt ?? $this->carbon->now();
        $task->created_at             = $taskData->createdAt ?? ($this->created_at ?? $this->carbon->now());

        return $task;
    }

    public function customToArray(Task $task): array
    {
        return [
            'full_name'          => $task->full_name,
            'mobile'             => $task->mobile,
            'email'              => $task->email,
            'entity_title'       => $task->entity_title,
            'variable_values'    => $task->variable_values,
            'payload'            => $task->payload,
            'state'              => $task->state->name_fa,
            'owner'              => $task->owner?->display_name,
            'next_followup_date' => nice_date($task->next_followup_date, 'Y-m-d H:i:s'),
            'priority'           => $task->priority->toPersian(),
        ];
    }
}
