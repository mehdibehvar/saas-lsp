<?php

namespace App\Core\BPMS\Policies;

use App\Core\BPMS\Entities\Workflow;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;

// TODO: develop WorkflowPolicy.
class WorkflowPolicy
{
    public function viewAny(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function screen(User $user, Workflow $workflow): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Workflow $workflow): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Workflow $workflow): AccessResponse
    {
        return AccessResponse::allow();
    }
}
