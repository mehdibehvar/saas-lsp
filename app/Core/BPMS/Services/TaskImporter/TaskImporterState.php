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

class TaskImporterState
{
    private int $storedTasksCount = 0;

    private int $duplicatedTasksCount = 0;

    private array $duplicatedTasksIds = [];

    private int $invalidTasksCount = 0;

    private array $invalidTasksIds = [];

    private int $failedTasksCount = 0;

    private array $failedTasksIds = [];

    public function addDuplicatedTask(int $id): void
    {
        $this->duplicatedTasksIds[] = $id;
    }

    public function addFailedTask(int $id): void
    {
        $this->failedTasksIds[] = $id;
    }

    public function addInvalidTask(int $id): void
    {
        $this->invalidTasksIds[] = $id;
    }

    public function incrementStoredTasksCount(): void
    {
        ++$this->storedTasksCount;
    }

    public function incrementDuplicatedTasksCount(): void
    {
        ++$this->duplicatedTasksCount;
    }

    public function incrementInvalidTasksCount(): void
    {
        ++$this->invalidTasksCount;
    }

    public function incrementFailedTasksCount(): void
    {
        ++$this->failedTasksCount;
    }

    public function getStoredTasksCount(): int
    {
        return $this->storedTasksCount;
    }

    public function getDuplicatedTasksCount(): int
    {
        return $this->duplicatedTasksCount;
    }

    public function getInvalidTasksCount(): int
    {
        return $this->invalidTasksCount;
    }

    public function getFailedTasksCount(): int
    {
        return $this->failedTasksCount;
    }

    public function getImplodedDuplicatedTasksIds(): string
    {
        return implode(',', $this->duplicatedTasksIds);
    }

    public function getImplodedInvalidTasksIds(): string
    {
        return implode(',', $this->invalidTasksIds);
    }

    public function getImplodedFailedTasksIds(): string
    {
        return implode(',', $this->failedTasksIds);
    }
}
