<?php

namespace App\Services\Access;

class AccessService
{
    public function can(array $abilities, $userGuard = null)
    {
        return auth($userGuard)->user()->can($abilities);
    }

    public function hasRole(string|array $role, $userGuard = null)
    {
        return auth($userGuard)->user()->hasRole($role);
    }

    public function redirectToForbiddenPageIfDoesNotHaveTheRole(string|array $role, $userGuard = null): void
    {
        if ($this->hasRole($role, $userGuard)) {
            abort(403);
        }
    }
}
