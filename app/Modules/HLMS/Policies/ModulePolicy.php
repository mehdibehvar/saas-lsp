<?php

namespace App\Core\EntityCustomType\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\General\Utilities\Module;
use App\Core\User\Entities\User;

// TODO: develop ModulePolicy.
class ModulePolicy
{
    // AccessResponse::deny('message', 'routeName');
    public function viewAny(User $user)
    {
        return AccessResponse::allow();
    }

    public function create(User $user)
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Module $module)
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Module $module)
    {
        return AccessResponse::allow();
    }
}
