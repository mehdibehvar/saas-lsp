<?php

namespace App\Core\BPMS\Policies;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;

// TODO: develop FollowupPolicy.
class FollowupPolicy
{
    public function create(User $user, Task $task)
    {
        return AccessResponse::allow();
    }

    public function refer(User $user, Task $task)
    {
        return AccessResponse::allow();
    }

    public function coupon(User $user, Task $task)
    {
        return AccessResponse::allow();
    }

    public function sendMessage(User $user, Task $task)
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Followup $followup, Task $task)
    {
        return AccessResponse::allow();
    }
}
