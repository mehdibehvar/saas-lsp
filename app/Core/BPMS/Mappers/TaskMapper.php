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

namespace App\Core\BPMS\Mappers;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Source;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\ValueObjects\TaskPayloadObject;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Repositories\WorkflowStateRepository;
use App\Core\BPMS\Utilities\SourceReader;
use App\Core\BPMS\Utilities\TaskUtility;
use App\Core\General\Utilities\OrNull;
use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TaskMapper
{
    public static function requestMap(
        Workflow $workflow,
        Request $request,
        ?User $creator = null,
    ): TaskDTO {
        $mobile = StringUtility::transformMobile($request->get('mobile'));
        $user   = TaskUtility::findUser(
            $mobile,
            $request->get('email'),
            OrNull::intOrNull($request->get('user'))
        );

        $taskData = new TaskDTO(
            workflow: $workflow,
            mobile: $mobile,
            fullName: $request->get('full_name'),
        );
        $taskData->creator          = $creator;
        $taskData->email            = $request->get('email');
        $taskData->userId           = $user?->id;
        $taskData->entityType       = $request->get('entity_type');
        $taskData->entityId         = OrNull::intOrNull($request->get('entity_id'));
        $taskData->variableValues   = html_anti_xss_recursive($request->get('variable_values'));
        $taskData->stateId          = OrNull::intOrNull($request->get('state'));
        $taskData->ownerId          = OrNull::intOrNull($request->get('owner'));
        $nextFollowupDate           = $request->get('next_followup_date');
        $taskData->nextFollowupDate = null !== $nextFollowupDate
            ? Carbon::parse($request->get('next_followup_date'))
            : null;
        $priority                   = $request->get('priority');
        $taskData->priority         = null !== $priority
            ? TaskPriority::from($request->get('priority'))
            : TaskPriority::default();
        $taskData->description      = html_anti_xss($request->get('description'));
        $source                     = $request->get('source');
        $taskData->sourceTitle      = $request->get('source_title')
            ?? SourceReader::extractTitle($source);
        $taskData->pinned           = $request->filled('pinned');

        [$taskData->sourceType, $taskData->sourceId] = SourceReader::extractEntity($source);
        $taskData->payload
            ->setTimeToCall($request->get('time2call'))
        ;

        return $taskData;
    }

    public static function entityMap(
        Task $task,
        TaskDTO $taskData,
        ?Source $source = null
    ): Task {
        $state = null;
        if (null !== $taskData->stateId) {
            /** @var null|WorkflowState $state */
            $state = WorkflowState::query()->find($taskData->stateId);
        }
        $task->workflow_id            = $taskData->workflow->id;
        $task->created_by             = $taskData->creator?->id;
        $task->entity_type            = $taskData->entityType;
        $task->entity_id              = $taskData->entityType ? $taskData->entityId : null;
        $task->owner_id               = $taskData->ownerId;
        $task->state_id               = self::getStateId($taskData, $state);
        $task->current_state_position = $state->position ?? StatePosition::Start;
        $task->user_id                = $taskData->userId;
        $task->full_name              = $taskData->fullName;
        $task->mobile                 = $taskData->mobile;
        $task->email                  = $taskData->email ?? $task->email;
        $task->description            = $taskData->description;
        $task->priority               = $taskData->priority;
        /*
         * We need values that are not sent in the request not to be removed
         *
         * Otherwise, the items that have not changed will not be found
         * We need to put the changed variables in the second parameter
         */
        $task->variable_values = array_replace_recursive(
            $taskData->variableValues ?? [],
            $task->variable_values ?? []
        );
        $payloadData = array_replace_recursive(
            $taskData->payload->toArray(),
            $task->payload->toArray()
        );
        $task->payload = (new TaskPayloadObject($payloadData['timeToCall']))
            ->setOtherData($payloadData)
        ;
        $task->must_done_at                ??= now()->addSeconds($taskData->workflow->max_duration);
        $task->source_id                   ??= $source?->id;
        $task->pinned                      = $taskData->pinned;
        $task->next_followup_date          = $taskData->nextFollowupDate;
        $task->failure_reason_id           = $taskData->failureReasonId ?? $task->failure_reason_id;
        $task->payment_id                  = $taskData->paymentId ?? $task->payment_id;
        $task->paid_at                     = $taskData->paidAt ?? $task->paid_at;
        $task->income                      = $taskData->income ?? $task->income;
        $task->seconds_to_done             = $taskData->secondsToDone ?? $task->seconds_to_done;
        $task->current_success_probability = $taskData->currentSuccessProbability ?? $task->current_success_probability;
        $task->last_followup_date          = $taskData->lastFollowupDate ?? $task->last_followup_date;
        $task->finalized_at                = $taskData->finalizedAt ?? $task->finalized_at;
        $task->updated_at                  = $taskData->updatedAt ?? now();
        $task->created_at                  = $taskData->createdAt ?? ($task->created_at ?? now());

        return $task;
    }

    private static function getStateId(TaskDTO $taskData, ?WorkflowState $state = null): ?int
    {
        if (null === $state) {
            return resolve(WorkflowStateRepository::class)
                ->firstStartState($taskData->workflow)
                ?->id
            ;
        }

        return $state->id;
    }
}
