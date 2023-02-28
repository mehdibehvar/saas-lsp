<?php

namespace App\Modules\Organization\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\Organization\Entities\Organization;

// TODO: develop OrganizationPolicy.
class OrganizationPolicy
{
    // AccessResponse::deny('message', 'routeName');
    public function viewAny(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function view(User $user, Organization $organization): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Organization $organization): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Organization $organization): AccessResponse
    {
        return AccessResponse::allow();
    }
}
