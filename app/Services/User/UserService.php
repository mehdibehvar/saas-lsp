<?php

namespace App\Services\User;

use Core\User\Entities\User;

class UserService
{
    public function user($guard = null): \Illuminate\Contracts\Auth\Authenticatable|null
    {
        return auth($guard)->user();
    }

    public function userId(): int
    {
        return $this->user()->id;
    }

    public function can(array|string $permission, User $user = null, string $guard = null): bool
    {
        return can($permission, $user, $guard);
    }

    public function hasRole(string|array $role): bool
    {
        return $this->user()->hasRole($role);
    }
}
