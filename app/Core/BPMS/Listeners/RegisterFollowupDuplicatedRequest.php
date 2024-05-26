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
use App\Core\BPMS\Services\TaskManager\TaskManager;

class RegisterFollowupDuplicatedRequest
{
    public function handle(DuplicateTaskRequested $event): void
    {
        $task = new Task();
        $task = resolve(TaskManager::class, ['task' => $task])
            ->prepare($event->duplicatedTask->workflow, $event->taskData);
        $followupDTO = new FollowupDTO(FollowupType::AutoAction);
        $followupDTO->payload = ['duplicated_request_data' => array_filter(
            resolve(TaskManager::class, ['task' => $task])->customToArray()
        )];
        $followupDTO->result = sprintf(
            '%s در فرم %s مجددا برای این تسک با اطلاعات زیر درخواست داده است.',
            $event->applicantName,
            $event->duplicatedTask->workflow->name_fa
        );
        $followup = $event->duplicatedTask->prepareFollowup($followupDTO);
        $followup->save();
    }
}
