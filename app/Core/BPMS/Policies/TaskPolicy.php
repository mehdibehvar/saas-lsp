<?php

namespace App\Core\BPMS\Policies;

// TODO: develop TaskPolicy.
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;

class TaskPolicy
{
    public function create(User $user, Workflow $workflow): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Workflow $workflow, Task $task): AccessResponse
    {
        return AccessResponse::allow();
    }
}
