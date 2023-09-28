<?php

namespace App\Core\Platform\Quickbar\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Platform\Icon\Entities\Icon;
use App\Core\Platform\Quickbar\Entities\QuickbarLink;
use App\Core\User\Entities\User;

// TODO: develop IconPolicy.
class QuickbarLinkPolicy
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

    public function update(User $user, QuickbarLink $quickbarLink): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, QuickbarLink $quickbarLink): AccessResponse
    {
        return AccessResponse::allow();
    }
}
