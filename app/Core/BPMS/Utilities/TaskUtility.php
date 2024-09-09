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

use App\Core\BPMS\Entities\Task;
use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;

class TaskUtility
{
    // TODO: Refactor
    public static function findUser(
        ?string $mobile,
        ?string $email,
        ?int $userId = null
    ): ?User {
        if (!empty($userId)) {
            $user = User::query()->find($userId);
        }

        if (empty($user) && !empty($mobile)) {
            $user = User::findByMobile($mobile);
        }

        if (empty($user) && !empty($email)) {
            $user = User::findByEmail($email);
        }

        return $user ?? null;
    }

    // TODO: Refactor
    public static function getRelatedEntityTitle(?BaseModelContract $entity): string
    {
        if (null === $entity) {
            return 'نامشخص';
        }

        return $entity->title ?? ($entity->name_fa ?? ($entity->title_fa ?? 'نامشخص'));
    }

    // TODO: Refactor
    public static function toArray(Task $task): array
    {
        return [
            'full_name'          => $task->full_name,
            'mobile'             => $task->mobile,
            'email'              => $task->email,
            'entity_title'       => $task->entity_title,
            'variable_values'    => $task->variable_values,
            'payload'            => $task->payload,
            'state'              => $task->state->name_fa,
            'owner'              => $task->owner?->display_name,
            'next_followup_date' => nice_date($task->next_followup_date, 'Y-m-d H:i:s'),
            'priority'           => $task->priority->toPersian(),
            'description'        => $task->description,
        ];
    }
}
