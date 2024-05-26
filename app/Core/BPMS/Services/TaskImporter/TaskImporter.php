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

namespace App\Core\BPMS\Services\TaskImporter;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Services\TaskManager\TaskManager;
use App\Core\BPMS\Validators\ImportTaskValidator;
use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TaskImporter
{
    public function __construct(
        private readonly Workflow $workflow,
        private readonly TaskImporterDTO $importerDTO,
        private readonly User $currentUser,
    ) {
    }

    /**
     * @throws \League\Csv\Exception
     */
    public function handle(): TaskImporterState
    {
        $importerState = new TaskImporterState();
        /*
         * To prevent registration UTM Logs.
         *
         * @see \App\Modules\Marketing\UtmLog\Listeners\RegisterUtmLogs
         */
        Cookie::forget(config('utmLog.utm_log_cookie_name'));
        $records            = $this->importerDTO->getRecords();
        $countOfOwners      = \count($this->importerDTO->getAvailableOwnerIds());
        $dispatchedDuration = $this->importerDTO->getDispatcherDuration();
        $duration           = $dispatchedDuration / \count($records);

        $now = now();
        foreach ($records as $i => $record) {
            $indexOfOwner                 = $i % $countOfOwners;
            $record['owner_id']           = $this->importerDTO->getAvailableOwnerIds()[$indexOfOwner];
            $record['last_followup_date'] = now()->toDateTimeString();
            $record['next_followup_date'] = $now->toDateTimeString();
            $now->addMinutes($duration * 60);

            DB::beginTransaction();

            try {
                $creator         = $this->getCreator($record);
                $record          = $this->normalizeRecord($record);
                $recordValidator = ImportTaskValidator::fromRequest($record);
                if ($this->isInvalidTask($recordValidator, $record)) {
                    DB::rollBack();
                    Log::error(
                        "رکورد شماره {$i} حاوی اطلاعات نادرست می باشد.",
                        [
                            'your_information' => $record,
                            'errors'           => $recordValidator->errors(),
                        ]
                    );
                    $importerState->incrementInvalidTasksCount();
                    $importerState->addInvalidTask($i);

                    continue;
                }
                $taskData = $this->getTaskData($record, $creator, $this->importerDTO->getEntityType(), $this->importerDTO->getEntityId());

                if ($this->isDuplicated($taskData)) {
                    DB::rollBack();
                    Log::error(
                        "رکورد شماره {$i} تکراری می باشد.",
                        $record
                    );
                    $importerState->incrementDuplicatedTasksCount();
                    $importerState->addDuplicatedTask($i);

                    continue;
                }

                $task = resolve(TaskManager::class, ['task' => new Task()])
                    ->prepare($this->workflow, $taskData);
                $task->save();
                event(new CreatedTask($task, $creator));
            } catch (\Exception|\TypeError $e) {
                $now->subMinutes($duration * 60);
                DB::rollBack();
                Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
                $importerState->incrementFailedTasksCount();
                $importerState->addFailedTask($i);

                continue;
            }
            DB::commit();
            $importerState->incrementStoredTasksCount();
            $importerState->incrementDispatchedTasksCount();
        }

        return $importerState;
    }

    private function getTaskData($record, $creator, $entityType = null, $entityId = null): TaskDTO
    {
        $taskData                            = new TaskDTO($record['full_name'], $record['mobile']);
        $taskData->creatorId                 = $creator->getKey();
        $taskData->owner                     = !empty($record['owner_id']) ? $record['owner_id'] : null;
        $taskData->state                     = !empty($record['state_id']) ? $record['state_id'] : null;
        $taskData->userId                    = !empty($record['user_id']) ? $record['user_id'] : null;
        $taskData->failureReasonId           = !empty($record['failure_reason_id']) ? $record['failure_reason_id'] : null;
        $taskData->email                     = !empty($record['email']) ? $record['email'] : null;
        $taskData->entityType                = $entityType ?? (!empty($record['entity_type']) ? $record['entity_type'] : null);
        $taskData->entityId                  = $entityId   ?? (!empty($record['entity_id']) ? $record['entity_id'] : null);
        $taskData->description               = !empty($record['description']) ? $record['description'] : null;
        $taskData->priority                  = !empty($record['priority']) ? TaskPriority::from($record['priority']) : null;
        $taskData->variableValues            = !empty($record['variable_values']) ? $record['variable_values'] : null;
        $taskData->payload                   = !empty($record['payload']) ? $record['payload'] : null;
        $taskData->paymentId                 = !empty($record['cart_id']) ? $record['cart_id'] : null;
        $taskData->paidAt                    = !empty($record['paid_at']) ? Carbon::parse($record['paid_at']) : null;
        $taskData->income                    = !empty($record['income']) ? $record['income'] : null;
        $taskData->secondsToDone             = !empty($record['seconds_to_done']) ? $record['seconds_to_done'] : null;
        $taskData->currentSuccessProbability = !empty($record['current_success_probability']) ? $record['current_success_probability'] : null;
        $taskData->lastFollowupDate          = !empty($record['last_followup_date']) ? Carbon::parse($record['last_followup_date']) : null;
        $taskData->nextFollowupDate          = !empty($record['next_followup_date']) ? Carbon::parse($record['next_followup_date']) : null;
        $taskData->finalizedAt               = !empty($record['finalized_at']) ? Carbon::parse($record['finalized_at']) : null;
        $taskData->createdAt                 = !empty($record['created_at']) ? Carbon::parse($record['created_at']) : null;
        $taskData->updatedAt                 = !empty($record['updated_at']) ? Carbon::parse($record['updated_at']) : null;

        return $taskData;
    }

    private function normalizeRecord(array $record): array
    {
        foreach ($record as $key => $value) {
            if ('NULL' === $value) {
                $record[$key] = null;

                continue;
            }

            if (StringUtility::checkValidNumeric($value)) {
                $record[$key] = (int) $value;

                continue;
            }

            if ('variable_values' === $key && \is_string($value)) {
                $record[$key] = json_decode($value, true);

                continue;
            }

            if ('payload' === $key && \is_string($value)) {
                $record[$key] = json_decode($value, true);

                continue;
            }

            if (\in_array($key, ['mobile', 'owner_mobile'], true) && !empty($value)) {
                $record[$key] = $mobile = StringUtility::transformMobile($value);
                $columnName   = 'mobile' === $key ? 'user_id' : 'owner_id';
                if (empty($recored[$columnName])) {
                    $record[$columnName] = User::query()->where('mobile', $mobile)->first(['id'])?->id;
                }
            }

            if (\in_array($key, ['email', 'owner_email'], true) && !empty($value)) {
                $columnName = 'email' === $key ? 'user_id' : 'owner_id';
                if (empty($recored[$columnName])) {
                    $record[$columnName] = User::query()->where('email', $value)->first(['id'])?->id;
                }
            }
        }

        return $record;
    }

    private function isInvalidTask(ImportTaskValidator $recordValidator, array $record): bool
    {
        if ($recordValidator->hasErrors()) {
            return true;
        }

        return !empty($record['workflow_id'])
            && $record['workflow_id'] !== $this->workflow->id;
    }

    private function getCreator(mixed $record): User
    {
        if (!empty($record['created_by'])) {
            $user = User::query()->find($record['created_by']);
            if (null !== $user) {
                return $user;
            }
        }

        return $this->currentUser;
    }

    private function isDuplicated(TaskDTO $taskData): bool
    {
        return $this->workflow->prevent_duplicates
            && null !== $this->workflow->isThereATask($taskData);
    }
}
