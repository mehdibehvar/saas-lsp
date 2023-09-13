<?php

namespace App\Core\User\Contracts;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;

abstract class Policy
{
    protected string $errorMessage = 'شما دسترسی به این بخش ندارید.';

    public function viewAny(User $user): AccessResponse
    {
        return has_min_access(RoleLevel::Reader, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny($this->errorMessage);
    }

    public function view(User $user, Model $entity): AccessResponse
    {
        return has_min_access(RoleLevel::Reader, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny($this->errorMessage);
    }

    public function create(User $user): AccessResponse
    {
        return has_min_access(RoleLevel::Author, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny($this->errorMessage);
    }

    public function update(User $user, Model $entity): AccessResponse
    {
        return has_min_access(RoleLevel::Editor, $this->module, $user) || $this->isOwner($user, $entity)
            ? AccessResponse::allow() : AccessResponse::deny($this->errorMessage);
    }

    public function delete(User $user, Model $entity): AccessResponse
    {
        return has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny($this->errorMessage);
    }

    public function like(User $user, Model $entity)
    {
        return has_min_access(RoleLevel::Reader, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny($this->errorMessage);
    }

    abstract protected function isOwner(User $user, Model $entity): bool;
}
