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
    private const INVALID_DATE_FORMAT = 'فرمت تاریخ برای سطرهای %s اشتباه می باشد لطفا فرمت را بصورت %s وارد کنید.';

    public int $storedCount = 0;

    public ?User $createdBy = null;

    public array $duplicatedRecords = [];

    public array $invalidRecords = [];

    public array $failedRecords = [];

    public array $invalidDateRecords = [];

    public function implodedDuplicatedRecordsKey(): string
    {
        return implode(',', $this->duplicatedRecords);
    }

    public function implodedInvalidDateRecords(): string
    {
        return implode(',', $this->invalidDateRecords);
    }

    public function implodedInvalidRecordsKey(): string
    {
        return implode(',', $this->invalidRecords);
    }

    public function implodedFailedRecordsKey(): string
    {
        return implode(',', $this->failedRecords);
    }

    public function getMessages(): array
    {
        $messages = [
            sprintf(self::STORED_TASKS_MESSAGE, $this->storedCount),
        ];

        if (count($this->duplicatedRecords) > 0) {
            $messages[] = sprintf(
                self::DUPLICATED_RECORDS_MESSAGE,
                count($this->duplicatedRecords),
                $this->implodedDuplicatedRecordsKey()
            );
        }

        if (count($this->invalidRecords) > 0) {
            $messages[] = sprintf(
                self::INVALID_RECORDS_MESSAGE,
                count($this->invalidRecords),
                $this->implodedInvalidRecordsKey()
            );
        }

        if (count($this->failedRecords) > 0) {
            $messages[] = sprintf(
                self::FAILED_RECORDS_MESSAGE,
                count($this->failedRecords),
                $this->implodedFailedRecordsKey()
            );
        }

        if (count($this->invalidDateRecords) > 0) {
            $messages[] = sprintf(
                self::INVALID_DATE_FORMAT,
                $this->implodedInvalidDateRecords(),
                '1404/01/01',
            );
        }

        return $messages;
    }
}
