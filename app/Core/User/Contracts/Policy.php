<?php

namespace App\Core\User\Contracts;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Exceptions\LSPInvalidData;

abstract class Policy
{
    public const forbiddenMessage = 'شما به این بخش دسترسی ندارید.';

    public function viewAny(User $user): AccessResponse
    {
        return has_min_access(RoleLevel::Reader, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function view(User $user, BaseModel $entity): AccessResponse
    {
        return has_min_access(RoleLevel::Reader, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function create(User $user): AccessResponse
    {
        return has_min_access(RoleLevel::Author, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function update(User $user, BaseModel $entity): AccessResponse
    {
        return has_min_access(RoleLevel::Editor, $this->module, $user) || $this->isOwner($user, $entity)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function delete(User $user, BaseModel $entity): AccessResponse
    {
        return has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function like(User $user, BaseModel $entity)
    {
        return has_min_access(RoleLevel::Reader, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    protected function isOwner(User $user, BaseModel $entity): bool
    {
        return false;
    }

    // Force child class to define property module
    public function __get($key)
    {
        if (!isset(static::$$key)) {
            throw new LSPInvalidData("Child class ".get_called_class()." failed to define $key property.");
        }

        return static::$$key;
    }
}
