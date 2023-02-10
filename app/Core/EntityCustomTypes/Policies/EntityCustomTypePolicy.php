<?php

namespace App\Core\EntityCustomTypes\Policies;

use App\Core\EntityCustomTypes\Entities\EntityCustomType;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;

// TODO: develop EntityCustomTypePolicy.
class EntityCustomTypePolicy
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

    public function update(User $user, EntityCustomType $entityCustomType)
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, EntityCustomType $entityCustomType)
    {
        return AccessResponse::allow();
    }
}
