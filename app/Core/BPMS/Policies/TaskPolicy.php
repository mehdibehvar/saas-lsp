<?php

namespace App\Core\BPMS\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\BPMS\Entities\Task;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;

class TaskPolicy extends Policy
{
    protected string $module = 'bpms';

    public function update(User $user, BaseModelContract $entity): AccessResponse
    {
        return $this->canManageTask($user, $entity);
    }

    public function delete(User $user, BaseModelContract $entity): AccessResponse
    {
        return $this->canManageTask($user, $entity);
    }

    protected function isOwner(User $user, BaseModelContract $entity): bool
    {
        return $user->id === $entity->getOwnerId();
    }

    private function canManageTask(User $user, Task $task): AccessResponse
    {
        if ($this->isOwner($user, $task)) {
            return AccessResponse::allow();
        }

        if ($task->workflow->workflow_manager === $user->id) {
            return AccessResponse::allow();
        }

        return has_min_access(RoleLevel::Manager, $this->module, $user)
            ? AccessResponse::allow()
            : AccessResponse::deny(trans('bpms::error-messages.cannot_manage_task'));
    }
}
