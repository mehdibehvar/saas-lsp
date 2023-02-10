<?php

namespace App\Services\Access;

use App\Core\Access\Entities\Permission;
use App\Core\Access\Entities\Role;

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

    public function roles(string $nameEn = null, string $nameFa = null, array $permissions = [])
    {
        return Role::whereOr('name_en', 'like', "%$nameEn%")
            ->orWhere('name_fa', 'like', "%$nameFa%")
            ->orWhereJsonContains('permissions', $permissions)->get();
    }

    public function permissions(string $nameEn = null, string $nameFa = null)
    {
        return Permission::whereOr('name_en', 'like', "%$nameEn%")
            ->orWhere('name_fa', 'like', "%$nameFa%")->get();
    }
}
