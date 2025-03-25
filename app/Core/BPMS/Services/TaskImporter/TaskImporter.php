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

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Events\TasksImported;
use App\Core\BPMS\Exceptions\DuplicateTaskException;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelectorMap;
use App\Core\BPMS\Services\DistributionTask\ManualDispatcher\ManualDispatchDTO;
use App\Core\BPMS\Services\DistributionTask\ManualDispatcher\ManualDispatcher;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use App\Core\BPMS\Services\TaskImporter\Exceptions\InvalidRecordException;
use App\Core\User\Repositories\UserRepository;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TaskImporter
{
    public function __construct(
        private readonly TaskImporterDTO $importerDTO,
        private readonly Dispatcher $dispatcher,
        private readonly RecordNormalizer $recordNormalizer,
        private readonly TaskImporterResponse $response,
        private readonly TaskCreator $taskCreator,
        private readonly UserRepository $userRepository,
        private readonly TaskRepository $taskRepository,
        private readonly ManualDispatcher $manualDispatcher,
    ) {
    }

    public function handle(): TaskImporterResponse
    {
        $this->preventRegisterUtmLogs();
        $durationInMinute = $this->getDurationInMinute();
        $defaultFollowupDate = now();
        $this->response->createdBy = $this->importerDTO->currentUser;

        foreach ($this->importerDTO->records as $key => $record) {
            $this->processRecord($record, $key, $defaultFollowupDate, $durationInMinute);
        }

        $this->dispatcher->dispatch(new TasksImported($this->response));
        return $this->response;
    }

    private function processRecord(
        array  $record,
        int    $key,
        Carbon $defaultFollowupDate,
        int    $durationInMinute
    ): bool {
        $record['last_followup_date'] = $defaultFollowupDate->toDateTimeString();

        DB::beginTransaction();
        try {
            $record = $this->validateRecord($record, $defaultFollowupDate, $key);
            $defaultFollowupDate->addMinutes($durationInMinute);
        } catch (InvalidRecordException $exception) {
            return $this->handleInvalidRecord($exception, $key, $record);
        } catch (InvalidFormatException) {
            $this->response->incrementFailedCount();
            $this->response->addFailedRecord($key);

            return false;
        }

        try {
            $task = $this->createTask($record);
            DB::commit();

            $this->response->incrementStoredCount();
            $this->dispatchTask($task, $record['next_followup_date']);

            return true;
        } catch (DuplicateTaskException) {
            return $this->handleDuplicateTask($key);
        } catch (\Throwable $exception) {
            return $this->handleFailedTask($exception, $key, $defaultFollowupDate, $durationInMinute);
        }
    }

    private function createTask(array $record): Task
    {
        return $this->taskCreator->create(
            $this->importerDTO,
            $this->importerDTO->currentUser,
            $record
        );
    }

    private function handleInvalidRecord(InvalidRecordException $exception, int $key, array $record): bool
    {
        $invalidItems = array_keys($exception->errors);
        if (in_array('mobile', $invalidItems, true)) {
            $this->handleInvalidTask($key);

            return false;
        }
        $record = $this->cleanRecord($invalidItems, $record);

        return true;
    }

    private function handleDuplicateTask(int $key): bool
    {
        $this->response->incrementDuplicatedCount();
        $this->response->addDuplicatedRecord($key);
        DB::commit();

        return false;
    }

    private function handleFailedTask(
        \Throwable $exception,
        int        $key,
        Carbon     $defaultFollowupDate,
        int        $durationInMinute
    ): bool {
        $defaultFollowupDate->addMinutes($durationInMinute);
        $this->handleFailedCreateTask($exception, $key);

        return false;
    }

    private function preventRegisterUtmLogs(): void
    {
        Cookie::forget(config('utmLog.utm_log_cookie_name'));
    }

    private function getDurationInMinute(): int
    {
        $recordCount = \count($this->importerDTO->records);
        if ($recordCount === 0) {
            return 0;
        }

        $durationInSeconds = round($this->importerDTO->dispatcherDuration / $recordCount);

        return (int) ($durationInSeconds * 60);
    }

    private function handleInvalidTask(int $key): void
    {
        DB::rollBack();
        $this->response->incrementInvalidCount();
        $this->response->addInvalidRecord($key);
    }

    private function handleFailedCreateTask(\Throwable $exception, int $key): void
    {
        DB::rollBack();
        Log::error($exception->getMessage(), ['exception' => $exception]);
        $this->response->incrementFailedCount();
        $this->response->addFailedRecord($key);
    }

    private function findUserId(array $record): ?int
    {
        return match(true) {
            !empty($record['user_id']) => (int) $record['user_id'],
            !empty($record['mobile']) => $this->findUserByField('mobile', $record['mobile']),
            !empty($record['email']) => $this->findUserByField('email', $record['email']),
            default => null
        };
    }

    private function findUserByField(string $field, string $value): ?int
    {
        return $this->userRepository
            ->findByField($field, $value)
            ->first()
            ?->id
        ;
    }

    private function findFullName(array $record): ?string
    {
        if (!empty($record['full_name'])) {
            return $record['full_name'];
        }

        return $this->findFullNameByUserId($record)
            ?? $this->findFullNameByMobile($record)
            ?? $this->findFullNameByEmail($record);
    }

    private function findFullNameByUserId(array $record): ?string
    {
        if (empty($record['user_id'])) {
            return null;
        }

        return $this->userRepository
            ->find($record['user_id'])
            ?->full_name
        ;
    }

    private function findFullNameByMobile(array $record): ?string
    {
        if (empty($record['mobile'])) {
            return null;
        }

        return $this->taskRepository
            ->findByField('mobile', $record['mobile'])
            ->first()
            ?->full_name
        ;
    }

    private function findFullNameByEmail(array $record): ?string
    {
        if (empty($record['email'])) {
            return null;
        }

        return $this->taskRepository
            ->findByField('email', $record['email'])
            ->first()
            ?->full_name
        ;
    }

    private function cleanRecord(array $invalidItems, array $record): array
    {
        return array_diff_key($record, array_flip($invalidItems));
    }

    private function dispatchTask(Task $task, Carbon $nextFollowupDate): void
    {
        $this->manualDispatcher->dispatch(
            new ManualDispatchDTO(
                task: $task,
                owners: $this->importerDTO->availableOwnerIds,
                dispatcher: $this->importerDTO->currentUser,
                ownerSelector: OwnerSelectorMap::Balance,
                datetimeSelector: DatetimeSelectorMap::MostIdle,
                nextFollowupDate: $nextFollowupDate,
                pinned: $this->importerDTO->pinned,
            )
        );
    }

    /**
     * @throws InvalidRecordException
     */
    private function validateRecord(array $record, Carbon $defaultFollowupDate, int|string $key): array
    {
        $record = $this->recordNormalizer->normalize($record);
        if (empty($record['next_followup_date'])) {
            $record['next_followup_date'] = $defaultFollowupDate;
        }

        $record['user_id'] = $this->findUserId($record);
        $record['full_name'] = $this->findFullName($record);

        RecordValidator::validate($this->importerDTO->workflow, $record, $key);

        return $record;
    }
}
