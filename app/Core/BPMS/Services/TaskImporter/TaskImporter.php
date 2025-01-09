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

use App\Core\BPMS\Events\TasksImported;
use App\Core\BPMS\Exceptions\DuplicateTaskException;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelectorMap;
use App\Core\BPMS\Services\DistributionTask\ManualDispatcher\BulkDispatchDTO;
use App\Core\BPMS\Services\DistributionTask\ManualDispatcher\ManualDispatcher;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use App\Core\BPMS\Services\TaskImporter\Exceptions\InvalidRecordException;
use App\Core\User\Repositories\UserRepository;
use App\Modules\Marketing\UtmLog\Listeners\RegisterUtmLogs;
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
        $now              = now();
        $createdTaskIds   = [];

        $this->response->createdBy = $this->importerDTO->currentUser;

        foreach ($this->importerDTO->records as $key => $record) {
            $record['last_followup_date'] = $now->toDateTimeString();
            $record['next_followup_date'] = $now->toDateTimeString();
            $now->addMinutes($durationInMinute);

            DB::beginTransaction();

            try {
                $record              = $this->recordNormalizer->normalize($record);
                $record['user_id']   = $this->findUserId($record);
                $record['full_name'] = $this->findFullName($record);
                RecordValidator::validate($this->importerDTO->workflow, $record, $key);
            } catch (InvalidRecordException $exception) {
                $invalidItems = array_keys($exception->errors);
                if (in_array('mobile', $invalidItems)) {
                    $this->handleInvalidTask($key);
                    continue;
                }
                $record = $this->cleanRecord($invalidItems, $record);
            }

            try {
                $task = $this->taskCreator->create(
                    $this->importerDTO,
                    $this->importerDTO->currentUser,
                    $record
                );
                $createdTaskIds[] = $task->id;
            } catch (DuplicateTaskException $exception) {
                $this->handleDuplicateException($key);

                continue;
            } catch (\Throwable $exception) {
                $now->subMinutes($durationInMinute);
                $this->handleFailedCreateTask($exception, $key);

                continue;
            }
            DB::commit();

            $this->response->incrementStoredCount();
        }

        $this->manualDispatcher->bulkDispatch(
            new BulkDispatchDTO(
                workflow: $this->importerDTO->workflow,
                taskIds: $createdTaskIds,
                owners: $this->importerDTO->availableOwnerIds,
                dispatcher: $this->importerDTO->currentUser,
                ownerSelector: OwnerSelectorMap::Balance,
                datetimeSelector: DatetimeSelectorMap::MostIdle,
                pinned: $this->importerDTO->pinned,
            )
        );

        $this->dispatcher->dispatch(
            new TasksImported($this->response)
        );

        return $this->response;
    }

    /**
     * To prevent registration UTM Logs.
     *
     * @see RegisterUtmLogs
     */
    private function preventRegisterUtmLogs(): void
    {
        Cookie::forget(config('utmLog.utm_log_cookie_name'));
    }

    private function getDurationInMinute(): int
    {
        $durationInSeconds = round(
            $this->importerDTO->dispatcherDuration / \count($this->importerDTO->records)
        );

        return (int) ($durationInSeconds * 60);
    }

    private function handleInvalidTask(int $key): void
    {
        DB::rollBack();
        $this->response->incrementInvalidCount();
        $this->response->addInvalidRecord($key);
    }

    private function handleDuplicateException(int $key): void
    {
        $this->response->incrementDuplicatedCount();
        $this->response->addDuplicatedRecord($key);
        // Commit transaction for register followup duplicated request.
        DB::commit();
    }

    private function handleFailedCreateTask(\Throwable $exception, int $key): void
    {
        DB::rollBack();
        Log::error($exception->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
        $this->response->incrementFailedCount();
        $this->response->addFailedRecord($key);
    }

    private function findUserId(array $record): ?int
    {
        if (!empty($record['user_id'])) {
            return (int) $record['user_id'];
        }

        if (!empty($record['mobile'])) {
            return $this->userRepository
                ->findByField('mobile', $record['mobile'])
                ->first()
                ?->id
            ;
        }

        if (!empty($record['email'])) {
            return $this->userRepository
                ->findByField('email', $record['email'])
                ->first()
                ?->id
            ;
        }

        return null;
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
            ?->full_name;
    }

    private function cleanRecord(array $invalidItems, array $record): array
    {
        foreach ($invalidItems as $invalidItem) {
            unset($record[$invalidItem]);
        }

        return $record;
    }
}
