<?php

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Events\TaskUpdated;
use App\Core\BPMS\Services\TaskManager\TaskManager;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;

class RegisterChangesTaskFollowup
{
    public function handle(TaskUpdated $event): void
    {
        $actor = BusinessEventUtil::getActor($event);
        if ($event->beforeUpdate->toArray() == $event->task->toArray()) {
            return;
        }
        $followupDTO = new FollowupDTO(FollowupType::TaskChanges);
        $followupDTO->creatorId = $actor?->id;
        $followupDTO->result = sprintf("این تسک توسط %s در تاریخ %s بروزرسانی شد.", $actor?->display_name, nice_date(now()));
        $followupDTO->nextFollowupDate = $event->task->next_followup_date;
        $followupDTO->stateId = $event->task->state_id;
        $followupDTO->referToId = $event->task->owner_id;
        $followupDTO->payload->changes = [
            'from' => resolve(TaskManager::class, ['task' => $event->beforeUpdate])->customToArray(),
            'to' => resolve(TaskManager::class, ['task' => $event->task])->customToArray(),
        ];
        $followupDTO->payload->variables = $event->beforeUpdate->workflow
            ->variables()
            ->pluck('name_fa', 'name_en')
            ->toArray();
        $followup = $event->beforeUpdate->prepareFollowup($followupDTO);
        $followup->save();
    }
}
