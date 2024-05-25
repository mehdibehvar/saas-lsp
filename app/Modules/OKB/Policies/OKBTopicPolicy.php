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

namespace App\Modules\OKB\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Models\Contracts\BaseModelContract;

class OKBTopicPolicy extends Policy
{
    protected string $module = 'okb';

    public function viewAny(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function view(User $user, BaseModelContract $entity): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function like(User $user, BaseModelContract $entity)
    {
        return AccessResponse::allow();
    }

    public function isOwner(User $user, BaseModelContract $entity): bool
    {
        // @var \App\Modules\OKB\Entities\OKBTopic $entity
        return $entity->creator_id === $user->id;
    }

    public function close(User $user, BaseModel $entity)
    {
        if ($this->isOwner($user, $entity)) {
            return AccessResponse::allow();
        }

        // @var \App\Modules\OKB\Entities\OKBTopic $entity
        return has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }
}
