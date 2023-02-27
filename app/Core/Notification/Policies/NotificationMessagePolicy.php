<?php

namespace App\Core\Notification\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Notification\Entities\NotificationMessage;
use App\Core\User\Entities\User;

// TODO: develop NotificationMessagePolicy.
class NotificationMessagePolicy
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

    public function view(User $user, NotificationMessage $notificationMessage): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, NotificationMessage $notificationMessage): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, NotificationMessage $notificationMessage): AccessResponse
    {
        return AccessResponse::allow();
    }
}
