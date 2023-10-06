<?php

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Events\TaskUpdated;

class RegisterChangesTaskFollowup
{
    public function handle(TaskUpdated $event)
    {
        $followupDTO = new FollowupDTO(
            $event->updatedBy->id,
            FollowupType::TaskChanges,
            sprintf("این تسک توسط %s در تاریخ %s بروزرسانی شد.", $event->updatedBy->display_name, nice_date(now())),
            null,
            null,
            $event->afterUpdate->next_followup_date,
            $event->afterUpdate->state_id,
            $event->afterUpdate->owner_id,
            [
                'changes' => [
                    'from' => $event->beforeUpdate->customToArray(),
                    'to' => $event->afterUpdate->customToArray()
                ],
                'variables' => $event->beforeUpdate->workflow->variables()->pluck('name_fa', 'name_en')->toArray()
            ],
        );
        $event->beforeUpdate->prepareFollowup($followupDTO)->save();
    }
}
