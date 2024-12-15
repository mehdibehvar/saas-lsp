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

use App\Core\User\Entities\User;

class TaskImporterResponse
{
    private const STORED_TASKS_MESSAGE = '%d تسک ذخیره و توزیع گردید.';

    private const DUPLICATED_RECORDS_MESSAGE = '%d تسک تکراری بود. سطرهای: %s';

    private const INVALID_RECORDS_MESSAGE = '%d تسک حاوی اطلاعات اشتباه بود. سطرهای: %s';

    private const FAILED_RECORDS_MESSAGE = '%d تسک ذخیره نشد. سطرهای: %s';

    public int $storedCount = 0;

    public int $duplicatedCount = 0;

    public array $duplicatedRecordsKey = [];

    public int $invalidCount = 0;

    public array $invalidRecordsKey = [];

    public int $failedCount = 0;

    public array $failedRecordsKey = [];

    public ?User $createdBy = null;

    public function addDuplicatedRecord(int $key): void
    {
        $this->duplicatedRecordsKey[] = $key;
    }

    public function addFailedRecord(int $key): void
    {
        $this->failedRecordsKey[] = $key;
    }

    public function addInvalidRecord(int $key): void
    {
        $this->invalidRecordsKey[] = $key;
    }

    public function incrementStoredCount(): void
    {
        ++$this->storedCount;
    }

    public function incrementDuplicatedCount(): void
    {
        ++$this->duplicatedCount;
    }

    public function incrementInvalidCount(): void
    {
        ++$this->invalidCount;
    }

    public function incrementFailedCount(): void
    {
        ++$this->failedCount;
    }

    public function implodedDuplicatedRecordsKey(): string
    {
        return implode(',', $this->duplicatedRecordsKey);
    }

    public function implodedInvalidRecordsKey(): string
    {
        return implode(',', $this->invalidRecordsKey);
    }

    public function implodedFailedRecordsKey(): string
    {
        return implode(',', $this->failedRecordsKey);
    }

    public function getMessages(): array
    {
        $messages = [
            sprintf(self::STORED_TASKS_MESSAGE, $this->storedCount),
        ];

        if ($this->duplicatedCount > 0) {
            $messages[] = sprintf(
                self::DUPLICATED_RECORDS_MESSAGE,
                $this->duplicatedCount,
                $this->implodedDuplicatedRecordsKey()
            );
        }

        if ($this->invalidCount > 0) {
            $messages[] = sprintf(
                self::INVALID_RECORDS_MESSAGE,
                $this->invalidCount,
                $this->implodedInvalidRecordsKey()
            );
        }

        if ($this->failedCount > 0) {
            $messages[] = sprintf(
                self::FAILED_RECORDS_MESSAGE,
                $this->failedCount,
                $this->implodedFailedRecordsKey()
            );
        }

        return $messages;
    }
}
