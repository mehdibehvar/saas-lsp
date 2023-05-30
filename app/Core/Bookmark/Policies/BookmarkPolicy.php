<?php

namespace App\Core\Bookmark\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;

class BookmarkPolicy
{
    public function toggle(User $user)
    {
        return AccessResponse::allow();
    }
}
