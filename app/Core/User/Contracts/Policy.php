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

namespace App\Core\User\Contracts;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Exceptions\LSPInvalidData;
use App\Models\BaseModel;
use App\Models\Contracts\BaseModelContract;

abstract class Policy
{
    public const forbiddenMessage = 'شما به این بخش دسترسی ندارید.';

    // Force child class to define property module
    public function __get($key)
    {
        if (! isset(static::${$key})) {
            throw new LSPInvalidData('Child class '.static::class." failed to define {$key} property.");
        }

        return static::${$key};
    }

    public function viewAny(User $user): AccessResponse
    {
        return has_min_access(RoleLevel::Reader, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function view(User $user, BaseModelContract $entity): AccessResponse
    {
        if ($this->isOwner($user, $entity)) {
            return AccessResponse::allow();
        }

        return has_min_access(RoleLevel::Reader, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function create(User $user): AccessResponse
    {
        return has_min_access(RoleLevel::Author, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function update(User $user, BaseModelContract $entity): AccessResponse
    {
        if ($this->isOwner($user, $entity)) {
            return AccessResponse::allow();
        }

        return has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function delete(User $user, BaseModelContract $entity): AccessResponse
    {
        return has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function like(User $user, BaseModelContract $entity)
    {
        return has_min_access(RoleLevel::Reader, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    protected function isOwner(User $user, BaseModelContract $entity): bool
    {
        return false;
    }
}
