<?php

namespace App\Core\Platform\Icon\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Platform\Icon\Entities\Icon;
use App\Core\User\Entities\User;

// TODO: develop IconPolicy.
class IconPolicy
{
    // AccessResponse::deny('message', 'routeName');
    public function viewAny(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function fetch(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function updateKeywords(User $user, Icon $icon): AccessResponse
    {
        return AccessResponse::allow();
    }
}
