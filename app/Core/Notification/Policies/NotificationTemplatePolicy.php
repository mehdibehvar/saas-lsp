<?php

namespace App\Core\Notification\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Notification\Entities\NotificationTemplate;
use App\Core\User\Entities\User;

class NotificationTemplatePolicy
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

    public function view(User $user, NotificationTemplate $notificationTemplate): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, NotificationTemplate $notificationTemplate): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, NotificationTemplate $notificationTemplate): AccessResponse
    {
        return AccessResponse::allow();
    }
}
