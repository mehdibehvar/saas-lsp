<?php

namespace App\Services\SafeExecution;

use Closure;
use Illuminate\Support\Facades\Log;

class SafeExecutionService
{
    public function __construct(
        private readonly LockManager $lockManager
    ) {
    }

    public function execute($task, Closure $callback)
    {
        $taskName = $this->getTaskName($task);
        $lockKey = 'lock:'.$taskName;

        if (! $this->lockManager->acquireLock($lockKey, 3600)) {
            Log::info("Skipped concurrent execution of {$taskName}");

            return;
        }

        try {
            return $callback();
        } finally {
            $this->lockManager->releaseLock($lockKey);
        }
    }

    private function getTaskName($task): string
    {
        if (is_object($task)) {
            return get_class($task);
        }

        return (string) $task;
    }
}
