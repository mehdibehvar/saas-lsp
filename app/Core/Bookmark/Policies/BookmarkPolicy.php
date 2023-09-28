<?php

namespace App\Core\Bookmark\Policies;

use App\Core\Bookmark\Entities\Bookmark;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;

class BookmarkPolicy
{
    public function mark(User $user)
    {
        return AccessResponse::allow();
    }

    public function unmark(User $user, Bookmark $bookmark)
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Bookmark $bookmark)
    {
        return AccessResponse::allow();
    }
}
