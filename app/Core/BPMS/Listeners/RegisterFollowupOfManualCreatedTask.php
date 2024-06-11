<?php

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Events\ManuallyCreatedTask;

class RegisterFollowupOfManualCreatedTask
{
    public function handle(ManuallyCreatedTask $event): void
    {
        if (empty($event->description)) {
            return;
        }

        $followupDTO = new FollowupDTO(FollowupType::Followup);
        $followupDTO->result = $event->description;
        $followupDTO->creatorId = $event->creator->id;
        $followupDTO->stateId = $event->task->state_id;
        $followup = $event->task->prepareFollowup($followupDTO);
        $followup->save();
    }
}
