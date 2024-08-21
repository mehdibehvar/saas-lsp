<?php

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\Events\DuplicateTaskRequested;

class UpdateNextFollowupDateAfterDuplicatedRequest
{
    public function handle(DuplicateTaskRequested $event): void
    {
        $duplicatedTask = $event->duplicatedTask;
        $workflow = $duplicatedTask->workflow;
        $duplicatedTask->next_followup_date = now()
            ->addMinutes(5)
            ->addHours(
                $workflow->distribution_plan['propagation_delay'] ?? 1
            )
        ;
        $duplicatedTask->save();
    }
}
