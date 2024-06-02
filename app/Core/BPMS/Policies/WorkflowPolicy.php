<?php

namespace App\Core\BPMS\Policies;

use App\Core\BPMS\Entities\Workflow;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Models\Contracts\BaseModelContract;

class WorkflowPolicy extends Policy
{
    protected string $module = 'bpms';

    public function canInsertTasks(?User $user, Workflow $workflow)
    {
        return $user->id === $workflow->workflow_manager || $user->hasPosition(['platform_owner', 'sales_manager'])
            ? AccessResponse::allow() : AccessResponse::deny(parent::forbiddenMessage);
    }

    protected function isOwner(User $user, BaseModelContract $entity): bool
    {
        return $entity->workflow_manager == $user->id;
    }
}
