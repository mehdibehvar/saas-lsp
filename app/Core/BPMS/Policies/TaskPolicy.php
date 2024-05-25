<?php

namespace App\Core\BPMS\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Models\Contracts\BaseModelContract;

class TaskPolicy extends Policy
{
    protected string $module = 'bpms';

    public function delete(User $user, BaseModelContract $entity): AccessResponse
    {
        return has_min_access(RoleLevel::Supervisor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(static::forbiddenMessage);
    }
}
