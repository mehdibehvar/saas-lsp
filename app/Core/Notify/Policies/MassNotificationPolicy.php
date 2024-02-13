<?php

namespace App\Core\Notify\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Notify\Entities\EventNotification;
use App\Core\User\Entities\User;

// TODO: develop MassNotificationPolicy.
class MassNotificationPolicy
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

    public function view(User $user, EventNotification $notificationMessage): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, EventNotification $notificationMessage): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, EventNotification $notificationMessage): AccessResponse
    {
        return AccessResponse::allow();
    }
}
