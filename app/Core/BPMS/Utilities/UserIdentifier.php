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

namespace App\Core\BPMS\Utilities;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\DTOs\UserIdentifierDTO;
use App\Core\BPMS\Entities\Task;

class UserIdentifier
{
    /**
     * @return array<UserIdentifierDTO>
     */
    public static function fromTaskData(TaskDTO $taskData): array
    {
        $identifiers = [];
        if (null !== $taskData->userId) {
            $identifiers[] = new UserIdentifierDTO('user_id', $taskData->userId);
        }

        if (null !== $taskData->mobile) {
            $identifiers[] = new UserIdentifierDTO('mobile', $taskData->mobile);
        }

        if (null !== $taskData->email) {
            $identifiers[] = new UserIdentifierDTO('email', $taskData->email);
        }

        if (empty($identifiers)) {
            throw new \RuntimeException('Your task data is invalid!');
        }

        return $identifiers;
    }

    public static function fromTask(Task $task): array
    {
        $identifiers = [];
        if (null !== $task->user_id) {
            $identifiers[] = new UserIdentifierDTO('user_id', $task->user_id);
        }

        if (null !== $task->mobile) {
            $identifiers[] = new UserIdentifierDTO('mobile', $task->mobile);
        }

        if (null !== $task->email) {
            $identifiers[] = new UserIdentifierDTO('email', $task->email);
        }

        if (empty($identifiers)) {
            throw new \RuntimeException('Your task data is invalid!');
        }

        return $identifiers;
    }
}
