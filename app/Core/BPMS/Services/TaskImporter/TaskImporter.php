<?php

namespace App\Core\BPMS\Services\TaskImporter;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Validators\ImportTaskValidator;
use App\Core\General\Utilities\IntegerUtility;
use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TaskImporter
{
    public function __construct(
        private readonly Workflow        $workflow,
        private readonly TaskImporterDTO $importerDTO,
        private readonly User            $currentUser,
    ) {
    }

    /**
     * @throws \League\Csv\Exception
     */
    public function handle(): TaskImporterState
    {
        $importerState = new TaskImporterState();
        /**
         * To prevent registration UTM Logs.
         *
         * @see \App\Modules\Marketing\UtmLog\Listeners\RegisterUtmLogs
         */
        Cookie::forget(config('utmLog.utm_log_cookie_name'));
        $countOfOwners = count($this->importerDTO->getAvailableOwnerIds());
        $dispatchedDuration = $this->importerDTO->getDispatcherDuration();
        $followUpDates = [];
        foreach ($this->importerDTO->getCsvFile()->getRecords() as $i => $record) {
            $indexOfOwner = $i % $countOfOwners;
            $record['owner_id'] = $this->importerDTO->getAvailableOwnerIds()[$indexOfOwner];
            $record['last_followup_date'] = now()->toDateTimeString();
            $followUpDates[$indexOfOwner] = $followUpDates[$indexOfOwner] ?? now();
            $followUpDate = ($followUpDates[$indexOfOwner])->addHours($dispatchedDuration)->startOfMinute();
            $followUpDates[$indexOfOwner] = $followUpDate;
            $record['next_followup_date'] = $followUpDate->toDateTimeString();
            DB::beginTransaction();
            try {
                $creator = $this->getCreator($record);
                $record = $this->normalizeRecord($record);
                $recordValidator = ImportTaskValidator::fromRequest($record);
                if ($this->isInvalidTask($recordValidator, $record)) {
                    DB::rollBack();
                    Log::error(
                        "رکورد شماره {$i} حاوی اطلاعات نادرست می باشد.",
                        ['your_information' => $record, 'errors' => $recordValidator->errors()]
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

                $task = new Task();
                $task->prepareTask($this->workflow, $taskData)->save();
                event(new CreatedTask($task, $creator));
            } catch (\Exception|\TypeError $e) {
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
        return (new TaskDTO($record['full_name'], $record['mobile']))
            ->setCreatorId($creator->getKey())
            ->setOwner(!empty($record['owner_id']) ? $record['owner_id'] : null)
            ->setState(!empty($record['state_id']) ? $record['state_id'] : null)
            ->setUserId(!empty($record['user_id']) ? $record['user_id'] : null)
            ->setFailureReasonId(!empty($record['failure_reason_id']) ? $record['failure_reason_id'] : null)
            ->setEmail(!empty($record['email']) ? $record['email'] : null)
            ->setEntityType($entityType ?? (!empty($record['entity_type']) ? $record['entity_type'] : null))
            ->setEntityId($entityId ?? (!empty($record['entity_id']) ? $record['entity_id'] : null))
            ->setDescription(!empty($record['description']) ? $record['description'] : null)
            ->setPriority(!empty($record['priority']) ? TaskPriority::from($record['priority']) : null)
            ->setVariableValues(!empty($record['variable_values']) ? $record['variable_values'] : null)
            ->setPayload(!empty($record['payload']) ? $record['payload'] : null)
            ->setPaymentId(!empty($record['cart_id']) ? $record['cart_id'] : null)
            ->setPaidAt(!empty($record['paid_at']) ? Carbon::parse($record['paid_at']) : null)
            ->setIncome(!empty($record['income']) ? $record['income'] : null)
            ->setSecondsToDone(!empty($record['seconds_to_done']) ? $record['seconds_to_done'] : null)
            ->setCurrentSuccessProbability(!empty($record['current_success_probability']) ? $record['current_success_probability'] : null)
            ->setLastFollowupDate(!empty($record['last_followup_date']) ? Carbon::parse($record['last_followup_date']) : null)
            ->setNextFollowupDate(!empty($record['next_followup_date']) ? Carbon::parse($record['next_followup_date']) : null)
            ->setFinalizedAt(!empty($record['finalized_at']) ? Carbon::parse($record['finalized_at']) : null)
            ->setCreatedAt(!empty($record['created_at']) ? Carbon::parse($record['created_at']) : null)
            ->setUpdatedAt(!empty($record['updated_at']) ? Carbon::parse($record['updated_at']) : null);
    }

    private function normalizeRecord(array $record): array
    {
        foreach ($record as $key => $value) {
            if ($value === "NULL") {
                $record[$key] = null;
                continue;
            }

            if (StringUtility::checkValidNumeric($value)) {
                $record[$key] = (int) $value;
                continue;
            }

            if ($key === 'variable_values' && is_string($value)) {
                $record[$key] = json_decode($value, true);
                continue;
            }

            if ($key === 'payload' && is_string($value)) {
                $record[$key] = json_decode($value, true);
                continue;
            }

            if (in_array($key, ['mobile', 'owner_mobile']) && !empty($value)) {
                $mobile = $value;
                if (strlen($value) === 10) {
                    $record[$key] = $mobile = "0{$value}";
                }
                $columnName = $key === 'mobile' ? 'user_id' : 'owner_id';
                if (empty($recored[$columnName])) {
                    $record[$columnName] = User::query()->where('mobile', $mobile)->first(['id'])?->id;
                }
            }

            if (in_array($key, ['email', 'owner_email']) && !empty($value)) {
                $columnName = $key === 'email' ? 'user_id' : 'owner_id';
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
            && $record['workflow_id'] != $this->workflow->id;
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
