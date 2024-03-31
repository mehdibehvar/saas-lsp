<?php

namespace App\Core\BPMS\Services\TaskImporter;

class TaskImporterState
{
    private int $storedTasksCount = 0;

    private int $dispatchedTasksCount = 0;

    private int $duplicatedTasksCount = 0;

    private array $duplicatedTasksIds = [];

    private int $invalidTasksCount = 0;

    private array $invalidTasksIds = [];

    private int $failedTasksCount = 0;

    private array $failedTasksIds = [];

    public function addDuplicatedTask(int $id)
    {
        $this->duplicatedTasksIds[] = $id;
    }

    public function addFailedTask(int $id)
    {
        $this->failedTasksIds[] = $id;
    }

    public function addInvalidTask(int $id)
    {
        $this->invalidTasksIds[] = $id;
    }

    public function incrementStoredTasksCount()
    {
        ++$this->storedTasksCount;
    }

    public function incrementDuplicatedTasksCount()
    {
        ++$this->duplicatedTasksCount;
    }

    public function incrementInvalidTasksCount()
    {
        ++$this->invalidTasksCount;
    }

    public function incrementFailedTasksCount()
    {
        ++$this->failedTasksCount;
    }

    public function incrementDispatchedTasksCount()
    {
        ++$this->dispatchedTasksCount;
    }

    public function getDispatchedTasksCount(): int
    {
        return $this->dispatchedTasksCount;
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

    public function getDuplicatedTasksIds(): array
    {
        return $this->duplicatedTasksIds;
    }

    public function getInvalidTasksIds(): array
    {
        return $this->invalidTasksIds;
    }

    public function getFailedTasksIds(): array
    {
        return $this->failedTasksIds;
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
