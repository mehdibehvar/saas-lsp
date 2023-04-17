<?php

namespace App\Core\Access\Listeners;

use App\Core\Access\Entities\Role;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\Entities\Employee;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Cache;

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
        $userPrevPermissions = $user->permissions ?? [];
        $rolesIds = $event->rolesIds;
        $roles = Role::findMany($rolesIds);
        $permissions = $userPrevPermissions;
        foreach ($roles as $role) {
            foreach ($role->permissions as $permission) {
                $moduleName = strtolower(explode('_', $role->name_en)[0]);
                if (in_array("$moduleName:$permission", $userPrevPermissions)) {
                    continue;
                }

                $permissions[] = "$moduleName:$permission";
            }
        }

        $user->update([
            'permissions' => $permissions,
        ]);


        $this->renewUserInCache($user);
    }


    private function renewUserInCache(User $user): void
    {
        $updatedUser = User::find($user->id);
        Cache::delete('current_user');
        Cache::delete('is_employee');

        Cache::forever('current_user', $updatedUser);
        Cache::forever('is_employee', Employee::where('user_id', $updatedUser->id)->count());
    }
}
