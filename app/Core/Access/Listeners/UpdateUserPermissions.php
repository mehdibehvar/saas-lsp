<?php

namespace App\Core\Access\Listeners;

use App\Core\Access\Entities\Role;
use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Support\Facades\DB;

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
        $rolesIds = $event->rolesIds;
        $roles = Role::findMany($rolesIds);
        $permissions = [];
        foreach ($roles as $role) {
            if (!$role->module_id) {
                continue;
            }
            $subModules = Platform::query()
                ->where('parent_id', Platform::find($role->module_id)->id)
                ->where('type', PlatformType::SubModule)
                ->get();

            foreach ($role->permissions as $permission) {
                $moduleName = strtolower(explode('_', $role->name_en)[0]);
                $permissions[] = "$moduleName:$permission";
            }

            foreach ($subModules as $subModule) {
                foreach ($role->permissions as $permission) {
                    $permissions[] = "$subModule->slug:$permission";
                }
            }
        }

        User::find($user->id)->update([
            'permissions' => array_values(array_unique($permissions)),
        ]);
    }
}
