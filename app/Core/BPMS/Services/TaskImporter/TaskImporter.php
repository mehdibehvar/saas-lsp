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

namespace App\Core\BPMS\Services\TaskImporter;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\ValueObjects\TaskPayloadObject;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Events\DuplicateTaskRequested;
use App\Core\BPMS\Events\ManuallyCreatedTask;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\TaskManager\TaskManager;
use App\Core\BPMS\Utilities\TaskUtility;
use App\Core\BPMS\Validators\ImportTaskValidator;
use App\Core\General\Utilities\StringUtility;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;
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
        private readonly Carbon $carbon,
    ) {
    }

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

        $now = $this->carbon->now();
        foreach ($records as $i => $record) {
            $indexOfOwner                 = $i % $countOfOwners;
            $record['owner_id']           = $this->importerDTO->getAvailableOwnerIds()[$indexOfOwner];
            $record['last_followup_date'] = $now->toDateTimeString();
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
                $taskData = $this->getTaskData($record, $creator);
                $duplicatedTask = $this->findDuplicated($taskData);
                if (null !== $duplicatedTask && $this->workflow->prevent_duplicates) {
                    DB::rollBack();
                    Log::error(
                        "رکورد شماره {$i} تکراری می باشد.",
                        $record
                    );
                    $importerState->incrementDuplicatedTasksCount();
                    $importerState->addDuplicatedTask($i);
                    event(
                        new DuplicateTaskRequested(
                            $duplicatedTask,
                            $taskData,
                            trans('bpms::import-tasks.duplicated_task')
                        )
                    );

                    continue;
                }

                $task = resolve(TaskManager::class)
                    ->prepare($this->workflow, $taskData)
                ;
                $task->save();
                event(new CreatedTask($task, $creator));
                event(new ManuallyCreatedTask(
                    $task,
                    $creator,
                    $this->getFirstFollowupDescription($creator, $task),
                    FollowupType::Dispatch,
                ));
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

    private function getTaskData($record, $creator): TaskDTO
    {
        $taskData                            = new TaskDTO($record['full_name'], $record['mobile']);
        $taskData->creatorId                 = $creator->getKey();
        $taskData->owner                     = $record['owner_id']                    ?? null;
        $taskData->stateId                   = $record['state_id']                    ?? null;
        $taskData->userId                    = $record['user_id']                     ?? null;
        $taskData->failureReasonId           = $record['failure_reason_id']           ?? null;
        $taskData->email                     = $record['email']                       ?? null;
        $taskData->entityType                = $this->importerDTO->getEntityType()    ?? ($record['entity_type'] ?? null);
        $taskData->entityId                  = $this->importerDTO->getEntityId()      ?? ($record['entity_id'] ?? null);
        $taskData->description               = $record['description']                 ?? $this->getDefaultDescription();
        $taskData->priority = $record['priority'] !== null ? TaskPriority::from($record['priority']) : TaskPriority::Medium;
        $taskData->variableValues            = $record['variable_values']             ?? null;
        $payloadData = new TaskPayloadObject(
            $record['payload']['source'] ?? 'ثبت دستی',
            $record['payload']['timeToCall'] ?? null
        );
        $taskData->payload = $payloadData->setOtherData($record['payload'] ?? []);
        $taskData->paymentId                 = $record['cart_id']                     ?? null;
        $taskData->paidAt                    = $record['paid_at']                     ?? null;
        $taskData->income                    = $record['income']                      ?? null;
        $taskData->secondsToDone             = $record['seconds_to_done']             ?? null;
        $taskData->currentSuccessProbability = $record['current_success_probability'] ?? null;
        $taskData->lastFollowupDate          = $record['last_followup_date']          ?? null;
        $taskData->nextFollowupDate          = $record['next_followup_date']          ?? null;
        $taskData->finalizedAt               = $record['finalized_at']                ?? null;
        $taskData->createdAt                 = $record['created_at']                  ?? null;
        $taskData->updatedAt                 = $record['updated_at']                  ?? null;

        return $taskData;
    }

    private function normalizeRecord(array $record): array
    {
        foreach ($record as $key => $value) {
            if ('NULL' === $value || empty($value)) {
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

            if (\in_array($key, ['mobile', 'owner_mobile'], true)) {
                $record[$key] = StringUtility::transformMobile((string) $value);
                $columnName   = 'mobile' === $key ? 'user_id' : 'owner_id';
                if (!empty($recored[$columnName])) {
                    continue;
                }
                $record[$columnName] = User::query()
                    ->where('mobile', $record[$key])
                    ->first(['id'])
                    ?->id
                ;
            }

            if (\in_array($key, ['email', 'owner_email'], true)) {
                $columnName = 'email' === $key ? 'user_id' : 'owner_id';
                if (!empty($recored[$columnName])) {
                    continue;
                }
                $record[$columnName] = User::query()
                    ->where('email', $value)
                    ->first(['id'])
                    ?->id
                ;
            }

            if (\in_array($key, [
                'last_followup_date',
                'next_followup_date',
                'finalized_at',
                'created_at',
                'updated_at',
            ], true)) {
                $record[$key] = Carbon::parse($record[$key]);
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
        if (empty($record['created_by'])) {
            return $this->currentUser;
        }

        $user = User::query()->find($record['created_by']);
        if (null !== $user) {
            return $user;
        }

        return $this->currentUser;
    }

    private function findDuplicated(TaskDTO $taskData): ?Task
    {
        return resolve(TaskRepository::class)
            ->isThereATask($this->workflow, $taskData);
    }

    private function getDefaultDescription(): string
    {
        return trans('bpms::import-tasks.default_description', [
            'product' => TaskUtility::getRelatedEntityTitle($this->getRelatedEntity()),
            'date' => nice_date($this->carbon->now()),
        ]);
    }

    private function getFirstFollowupDescription(User $creator, $task): string
    {
        return trans('bpms::import-tasks.first_followup_description', [
            'creator' => $creator->full_name,
            'date' => nice_date($this->carbon->now()),
            'owner' => $task->owner?->full_name ?? 'نامشخص'
        ]);
    }

    private function getRelatedEntity(): ?BaseModelContract
    {
        return EntitiesMap::getEntity($this->importerDTO->getEntityType(), $this->importerDTO->getEntityId());
    }
}
