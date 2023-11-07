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
            ->setCreatorId($event->user->id)
            ->setResult(sprintf("این تسک توسط %s در تاریخ %s بروزرسانی شد.", $event->user->display_name, nice_date(now())))
            ->setNextFollowupDate($event->task->next_followup_date)
            ->setStateId($event->task->state_id)
            ->setReferToId($event->task->owner_id)
            ->setPayload([
                'changes' => [
                    'from' => $event->beforeUpdate->customToArray(),
                    'to' => $event->task->customToArray()
                ],
                'variables' => $event->beforeUpdate->workflow->variables()
                    ->pluck('name_fa', 'name_en')->toArray()
            ]);
        $followup = $event->beforeUpdate->prepareFollowup($followupDTO);
        $followup->save();
    }
}
