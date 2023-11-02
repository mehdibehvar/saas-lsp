<?php

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Events\TaskUpdated;

class RegisterChangesTaskFollowup
{
    public function handle(TaskUpdated $event)
    {
        $followupDTO = (new FollowupDTO(FollowupType::TaskChanges))
            ->setCreatorId($event->updatedBy->id)
            ->setResult(sprintf("این تسک توسط %s در تاریخ %s بروزرسانی شد.", $event->updatedBy->display_name, nice_date(now())))
            ->setNextFollowupDate($event->afterUpdate->next_followup_date)
            ->setStateId($event->afterUpdate->state_id)
            ->setReferToId($event->afterUpdate->owner_id)
            ->setPayload([
                'changes' => [
                    'from' => $event->beforeUpdate->customToArray(),
                    'to' => $event->afterUpdate->customToArray()
                ],
                'variables' => $event->beforeUpdate->workflow->variables()
                    ->pluck('name_fa', 'name_en')->toArray()
            ]);
        $followup = $event->beforeUpdate->prepareFollowup($followupDTO);
        $followup->save();
    }
}
