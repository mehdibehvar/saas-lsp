<?php

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\Events\DuplicateTaskRequested;
use App\Core\BPMS\Services\TaskDispatcher\AutomaticTaskDispatcher;

class RedistributionDuplicatedRequest
{
    public function handle(DuplicateTaskRequested $event): void
    {
        $duplicatedTask = $event->duplicatedTask;
        AutomaticTaskDispatcher::dispatch(
            $duplicatedTask,
            null,
            [$duplicatedTask->owner_id]
        );
    }
}
