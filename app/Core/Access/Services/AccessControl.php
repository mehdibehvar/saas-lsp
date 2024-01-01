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

namespace App\Core\Access\Services;

use App\Core\User\Entities\User;

class AccessControl
{
    public function __construct(
        private readonly User $user
    ) {
    }

    public function hasAccess(string $permission, string $module): bool
    {
        $userPermissions = $this->getUserPermissions();

        foreach ($userPermissions as $modulePermission) {
            list($moduleName, $permissionName) = $this->extractPermissionInfo($modulePermission);
            if ($this->isPermissionMatch($moduleName, $permissionName, $module, $permission)) {
                return true;
            }
        }

        return false;
    }

    private function getUserPermissions(): array
    {
        return $this->user->permissions ?? [];
    }

    private function extractPermissionInfo(string $modulePermission): array
    {
        return explode(':', $modulePermission);
    }

    private function isPermissionMatch(
        string $moduleName,
        string $permissionName,
        string $module,
        string $permission
    ): bool {
        return $moduleName === $module && $permissionName === $permission;
    }
}
