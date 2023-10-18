<?php

namespace App\Core\BPMS\TaskSeparatorService;

use Illuminate\Database\Eloquent\Collection;

class SeparateItem
{
    public int $count;
    public bool $isFinal = false;
    public bool $isMerged = false;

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

    public function setIsFinal(bool $isFinal): self
    {
        $this->isFinal = $isFinal;

        return $this;
    }

    public function setIsMerged(bool $isMerged): self
    {
        $this->isMerged = $isMerged;

        return $this;
    }
}
