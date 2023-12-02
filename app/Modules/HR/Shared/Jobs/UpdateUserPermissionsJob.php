<?php

namespace App\Modules\HR\Shared\Jobs;

use App\Core\Access\Entities\Role;
use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateUserPermissionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly int $userId, private readonly array $rolesIds)
    {
    }

    public function handle()
    {
        $user = UserService::find($this->userId);
        $roles = Role::query()->findMany($this->rolesIds);
        $permissions = [];

        foreach ($roles as $role) {
            if (!$role->module_id) {
                continue;
            }
            $subModules = Platform::query()
                ->where('parent_id', Platform::find($role->module_id)->id)
                ->where('type', PlatformType::SubModule)
                ->get();

            //Giving module permission to the user
            foreach ($role->permissions as $permission) {
                $moduleName = strtolower(explode('_', $role->name_en)[0]);
                $permissions[] = "$moduleName:$permission";
            }

            //Giving submodule permissions of the above module to the user
            foreach ($subModules as $subModule) {
                foreach ($role->permissions as $permission) {
                    $permissions[] = "$subModule->slug:$permission";
                }
            }
        }

        User::query()->find($user->id)->update([
            'permissions' => array_values(array_unique($permissions)),
        ]);
    }
}
