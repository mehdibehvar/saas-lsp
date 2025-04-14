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
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Events\DuplicateTaskRequested;
use App\Core\BPMS\Mappers\TaskMapper;
use App\Core\BPMS\Services\CreateFollowup;
use App\Core\BPMS\Utilities\TaskUtility;

class RegisterFollowupDuplicatedRequest
{
    public function __construct(
        private readonly CreateFollowup $createFollowup,
    ) {
    }

    public function handle(DuplicateTaskRequested $event): void
    {
        $task = TaskMapper::entityMap(
            new Task(),
            $event->taskData
        );

        $followupData = new FollowupDTO(
            $event->duplicatedTask,
            FollowupType::Request
        );
        $followupData->creatorId = $event->taskData->creator->id ?? null;
        $followupData
            ->payload
            ->duplicatedRequestData = array_filter(TaskUtility::toArray($task));
        $followupData->result = $event->description;
        $this->createFollowup->execute($followupData);
    }
}
