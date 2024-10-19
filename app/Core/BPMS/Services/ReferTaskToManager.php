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

namespace App\Core\BPMS\Services;

use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\FollowupType;

class ReferTaskToManager
{
    public function __construct(
        private readonly CreateFollowup $createFollowup,
    ) {
    }

    public function refer(
        Task $task,
        string $description,
        ?WorkflowState $state = null
    ): void {
        $followupDTO            = new FollowupDTO($task, FollowupType::Refer);
        $followupDTO->referToId = $task->workflow->workflow_manager;
        $followupDTO->result    = $description;
        $followupDTO->stateId   = $state->id ?? $task->state_id;
        $this->createFollowup->execute($followupDTO);

        $task->owner_id = $task->workflow->workflow_manager;
        $task->pinned = true;
        $task->save();
    }
}
