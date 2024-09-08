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
use App\Core\BPMS\Services\TaskImporter\Exceptions\InvalidRecordException;
use App\Core\User\Entities\User;
use App\Modules\Marketing\UtmLog\Listeners\RegisterUtmLogs;
use App\Services\RecordNormalizer;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TaskImporter
{
    public function __construct(
        private readonly TaskImporterDTO $importerDTO,
        private readonly User $currentUser,
        private readonly Dispatcher $dispatcher,
        private readonly RecordNormalizer $recordNormalizer,
        private readonly TaskImporterResponse $response,
        private readonly TaskCreator $taskCreator,
    ) {
    }

    public function handle(): TaskImporterResponse
    {
        $this->preventRegisterUtmLogs();
        $countOfOwners    = \count($this->importerDTO->availableOwnerIds);
        $durationInMinute = $this->getDurationInMinute();
        $now              = now();

        foreach ($this->importerDTO->records as $key => $record) {
            $key                          = (int) $key;
            $record                       = $this->setOwner($record, $countOfOwners, $key);
            $record['last_followup_date'] = $now->toDateTimeString();
            $record['next_followup_date'] = $now->toDateTimeString();
            $now->addMinutes($durationInMinute);

            DB::beginTransaction();

            try {
                $record = $this->recordNormalizer->normalize($record);
                RecordValidator::validate($this->importerDTO->workflow, $record, $key);
                $this->taskCreator->create($this->importerDTO, $this->currentUser, $record);
            } catch (InvalidRecordException $exception) {
                $this->handleInvalidTask($key);

                continue;
            } catch (DuplicateTaskException $exception) {
                $this->handleDuplicateException($key);

                continue;
            } catch (\Exception|\TypeError $exception) {
                $now->subMinutes($durationInMinute);
                $this->handleFailedCreateTask($exception, $key);

                continue;
            }
            DB::commit();

            $this->response->incrementStoredCount();
        }

        $this->dispatcher->dispatch(
            new TasksImported($this->response)
        );

        return $this->response;
    }

    private function setOwner(array $record, int $countOfOwners, int $key): array
    {
        $indexOfOwner       = $key % $countOfOwners;
        $record['owner_id'] = $this->importerDTO->availableOwnerIds[$indexOfOwner];

        return $record;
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

        return $durationInSeconds * 60;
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
}
