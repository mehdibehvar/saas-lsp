<?php

namespace App\Modules\Dashboard\Utilities;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Model;

class DashboardUtility
{
    public static function loadAllowedRoles(array $entities): void
    {
        $rolesNames = array_merge(...array_column($entities, 'allowed_roles'));
        $roles = Position::query()->whereIn('name_en', $rolesNames)->get(['name_en', 'name_fa']);
        /* @var Model $entity */
        foreach ($entities as $entity) {
            $entity->setRelation('allowedRoles', $roles->whereIn('name_en', $entity->allowed_roles));
        }
    }

    public static function loadAllowedUsers(array $entities): void
    {
        $userIds = array_merge(...array_column($entities, 'allowed_users'));
        $users = User::query()->whereIn('id', $userIds)->get(['id', 'email', 'display_name']);
        /* @var Model $entity */
        foreach ($entities as $entity) {
            $entity->setRelation('allowedUsers', $users->whereIn('id', $entity->allowed_users));
        }
    }
}
