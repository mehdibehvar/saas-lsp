<?php

namespace App\Core\BPMS\Services\Timeline;

use App\Core\BPMS\Services\Timeline\Contract\Timeline;
use http\Exception\InvalidArgumentException;

class TimelineService implements Timeline
{
    private array $openTasksData;
    private array $doneTasksData;
    private array $tasksData;
    private array $levels;

    public function __construct(private readonly TimelineRepo $repo)
    {
    }

    public function prepareData(string $workflowType, int $ownerId): static
    {
        $this->levels = TimelineLevel::cases();

        $this->openTasksData = $this->repo
            ->provideOpenTasksDataForEachLevels($workflowType, $ownerId);

        $this->doneTasksData = $this->repo
            ->provideDoneTasksDataForEachLevels($workflowType, $ownerId);

        $this->tasksData = $this->mergeTasksData();

        return $this;
    }

    private function mergeTasksData()
    {
        $all = [];
        foreach ($this->openTasksData as $level => $tasksCount) {
            $all[$level] = $tasksCount + $this->doneTasksData[$level];
        }

        return $all;
    }

    public function currentLevel(): TimelineLevel
    {
        $currentLevel = null;
        foreach ($this->openTasksData as $level => $taskCount) {
            if ($taskCount > 0) {
                $currentLevel = $level;
                break;
            }
        }

        if (is_null($currentLevel)) {
            return TimelineLevel::All;
        }

        return $this->findLevel($currentLevel);
    }

    public function isCurrentLevel(string|TimelineLevel $level): bool
    {
        if ($level instanceof TimelineLevel) {
            return $this->currentLevel() == $level;
        }

        return $this->currentLevel()->value == $level;
    }

    public function levels(): array
    {
        return $this->levels;
    }

    public function findLevel(string $level): TimelineLevel
    {
        if (!in_array($level, array_column($this->levels(), 'value'))) {
            throw new InvalidArgumentException("$level is not valid!");
        }

        return TimelineLevel::from($level);
    }

    public function getProgress(): array
    {
        $progress = [];
        foreach ($this->tasksData as $level => $tasksCount) {
            if ($tasksCount == 0) {
                $progress[$level] = 0;
                continue;
            }

            $progress[$level] = round(($this->doneTasksData[$level] * 100) / $tasksCount);
        }

        return $progress;
    }

    public function taskCountInLevel(string|TimelineLevel $level): int
    {
        if (is_string($level)) {
            return (int)$this->tasksData[$level];
        }

        return (int)$this->tasksData[$level->value];
    }

    public function openTaskCountInLevel(string|TimelineLevel $level): int
    {
        if (is_string($level)) {
            return (int)$this->openTasksData[$level];
        }

        return (int)$this->openTasksData[$level->value];
    }

    public function doneTaskCountInLevel(string|TimelineLevel $level): int
    {
        if (is_string($level)) {
            return (int)$this->doneTasksData[$level];
        }

        return (int)$this->doneTasksData[$level->value];
    }
}
