<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Events\TaskUpdated;
use App\Core\BPMS\Services\CreateFollowup;
use App\Core\BPMS\Services\TaskManager\TaskManager;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;

class RegisterChangesTaskFollowup
{
    public function __construct(
        private readonly CreateFollowup $createFollowup
    ) {
    }

    public function handle(TaskUpdated $event): void
    {
        $actor = BusinessEventUtil::getActor($event);
        if ($event->beforeUpdate->toArray() === $event->task->toArray()) {
            return;
        }
        $followupDTO                   = new FollowupDTO($event->beforeUpdate, FollowupType::TaskChanges);
        $followupDTO->creatorId        = $actor?->id;
        $followupDTO->result           = sprintf(
            'این تسک توسط %s در تاریخ %s بروزرسانی شد.',
            $actor?->display_name,
            nice_date(now())
        );
        $followupDTO->nextFollowupDate = $event->task->next_followup_date;
        $followupDTO->stateId          = $event->task->state_id;
        $followupDTO->referToId        = $event->task->owner_id;
        $followupDTO->payload->changes = [
            'from' => resolve(TaskManager::class)->customToArray($event->beforeUpdate),
            'to'   => resolve(TaskManager::class)->customToArray($event->task),
        ];
        $followupDTO->payload->variables = $event->beforeUpdate->workflow
            ->variables()
            ->pluck('name_fa', 'name_en')
            ->toArray()
        ;
        $this->createFollowup->execute($followupDTO);
    }
}
