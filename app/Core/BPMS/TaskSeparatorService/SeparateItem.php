<?php

namespace App\Core\BPMS\TaskSeparatorService;

use Illuminate\Database\Eloquent\Collection;

class SeparateItem
{
    public readonly int $count;

    public function __construct(
        public readonly string $uniqueKey,
        public readonly string $title,
        public readonly Collection $tasks,
        public readonly bool $isFinal = false,
        public readonly bool $isMerged = false
    )
    {
        $this->count = $this->tasks->count();
    }
}
