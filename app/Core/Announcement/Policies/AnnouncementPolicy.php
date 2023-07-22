<?php

namespace App\Core\Announcement\Policies;

use App\Core\Announcement\Entities\Announcement;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;

// TODO: develop AnnouncementPolicy.
class AnnouncementPolicy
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

    public function view(User $user, Announcement $announcement): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Announcement $announcement): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Announcement $announcement): AccessResponse
    {
        return AccessResponse::allow();
    }
}
