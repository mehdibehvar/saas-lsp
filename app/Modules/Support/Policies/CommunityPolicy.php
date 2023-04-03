<?php

namespace App\Modules\Support\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Community;
use App\Modules\Support\Entities\Topic;

// TODO: develop CommunityPolicy.
class CommunityPolicy
{
    public function viewAny(User $user): AccessResponse
    {
        // return AccessResponse::deny('message');
        return AccessResponse::allow();
    }

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Community $community): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Community $community): AccessResponse
    {
        return AccessResponse::allow();
    }
}
