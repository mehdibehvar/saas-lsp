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
        $followupDTO = (new FollowupDTO(FollowupType::TaskChanges))
            ->setCreatorId($actor?->id)
            ->setResult(sprintf("این تسک توسط %s در تاریخ %s بروزرسانی شد.", $actor?->display_name, nice_date(now())))
            ->setNextFollowupDate($event->task->next_followup_date)
            ->setStateId($event->task->state_id)
            ->setReferToId($event->task->owner_id)
            ->setPayload([
                'changes' => [
                    'from' => resolve(TaskManager::class, ['task' => $event->beforeUpdate])->customToArray(),
                    'to' => resolve(TaskManager::class, ['task' => $event->task])->customToArray(),
                ],
                'variables' => $event->beforeUpdate->workflow->variables()
                    ->pluck('name_fa', 'name_en')->toArray()
            ]);
        $followup = $event->beforeUpdate->prepareFollowup($followupDTO);
        $followup->save();
    }
}
