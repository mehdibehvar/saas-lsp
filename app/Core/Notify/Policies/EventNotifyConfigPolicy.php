<?php

namespace App\Core\Notify\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\User\Entities\User;

// TODO: develop NotificationMessagePolicy.
class EventNotifyConfigPolicy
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

    public function view(User $user, EventNotifyConfig $eventNotifyConfig): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, EventNotifyConfig $eventNotifyConfig): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, EventNotifyConfig $eventNotifyConfig): AccessResponse
    {
        return AccessResponse::allow();
    }
}
