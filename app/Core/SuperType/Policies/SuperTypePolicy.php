<?php

namespace App\Core\SuperType\Policies;

use App\Core\SuperType\Entities\SuperType;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;

// TODO: develop SuperTypePolicy.
class SuperTypePolicy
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

    public function update(User $user, SuperType $superType)
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, SuperType $superType)
    {
        return AccessResponse::allow();
    }
}
