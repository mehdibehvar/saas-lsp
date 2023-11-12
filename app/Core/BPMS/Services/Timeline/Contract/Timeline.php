<?php

namespace App\Core\BPMS\Services\Timeline\Contract;

use App\Core\BPMS\Services\Timeline\TimelineLevel;

interface Timeline
{
    public function prepareData(string $workflowType, int $ownerId): static;

    public function currentLevel(): ?TimelineLevel;

    public function isCurrentLevel(string|TimelineLevel $level): bool;

    public function taskCountInLevel(TimelineLevel $level): int;

    public function openTaskCountInLevel(TimelineLevel $level): int;

    public function doneTaskCountInLevel(TimelineLevel $level): int;

    public function getProgress(): array;

    public function levels(): array;
}
