<?php

declare(strict_types = 1);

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
use App\Core\BPMS\Events\ManuallyCreatedTask;
use App\Core\BPMS\Services\CreateFollowup;

class RegisterFollowupOfManualCreatedTask
{
    public function __construct(
        private readonly CreateFollowup $createFollowup,
    ) {
    }

    public function handle(ManuallyCreatedTask $event): void
    {
        if (empty($event->description)) {
            return;
        }

        $followupDTO            = new FollowupDTO($event->task, $event->followupType);
        $followupDTO->result    = $event->description;
        $followupDTO->creatorId = $event->creator->id;
        $followupDTO->stateId   = $event->task->state_id;
        $this->createFollowup->execute($followupDTO);
    }
}
