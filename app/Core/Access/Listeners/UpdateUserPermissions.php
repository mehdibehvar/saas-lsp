<?php

namespace App\Core\Access\Listeners;

use App\Core\Access\Entities\Role;
use App\Core\User\Facades\UserService;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class UpdateUserPermissions
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param object $event
     * @return void
     */
    public function handle($event)
    {
        $user = UserService::find($event->userId);
        $userPermissions = $user->permissions;
        $rolesIds = $event->rolesIds;
        $roles = Role::findMany($rolesIds);

        $permissions = [];
        foreach ($roles as $role) {
            foreach ($role->permissions as $permission) {
                if (isset($userPermissions[$role->id]) and $userPermissions[$role->id][0] == $role->module_id and $userPermissions[$role->id][1] == $permission) {
                    continue;
                } else {
                    $permissions[$role->id] = [strtolower(explode('_', $role->name_en)[0]), $permission];
                }
            }
        }

        $user->update([
            'permissions' => $permissions,
        ]);
    }
}
