<?php

namespace App\Core\BPMS\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;

class StatePolicy
{
    protected string $module = 'bpms';

    public function updateActionForm(User $user, WorkflowState $state)
    {
        return has_min_access(RoleLevel::Editor, $this->module, $user) || $this->isWorkflowOwner($user, $state->workflow)
            ? AccessResponse::allow() : AccessResponse::deny('شما به این بخش دسترسی ندارید.');
    }

    private function isWorkflowOwner(User $user, Workflow $workflow)
    {
        return $workflow->workflow_manager == $user->id;
    }
}
