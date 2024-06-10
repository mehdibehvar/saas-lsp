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

namespace App\Core\User\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Models\Contracts\BaseModelContract;

class UserPolicy extends Policy
{
    protected string $module = 'user';

    public function viewAny(User $user): AccessResponse
    {
        return has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function getForSelect(User $user): AccessResponse
    {
        return has_min_access(RoleLevel::Reader, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function view(User $user, BaseModelContract $entity): AccessResponse
    {
        return has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function create(User $user): AccessResponse
    {
        return has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }
}
