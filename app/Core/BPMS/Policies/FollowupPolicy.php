<?php

namespace App\Core\BPMS\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;

class FollowupPolicy extends Policy
{
    protected string $module = 'bpms';

    public function create(User $user): AccessResponse
    {
        /** @var \App\Core\BPMS\Entities\Task $task */
        $task = request()->route('task');
        if ($user->id === $task->getOwnerId()) {
            return AccessResponse::allow();
        }

        if ($task->workflow->workflow_manager === $user->id) {
            return AccessResponse::allow();
        }

        $roleLevel = $task->owner_id !== (int) request()->get('refer_to_id')
            ? RoleLevel::Manager
            : RoleLevel::Editor;

        return has_min_access($roleLevel, $this->module, $user)
            ? AccessResponse::allow()
            : AccessResponse::deny(trans('bpms::error-messages.cannot_change_follower'));
    }
}
