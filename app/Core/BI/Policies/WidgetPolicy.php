<?php

namespace App\Core\BI\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;

class WidgetPolicy
{
    public function manage(User $user)
    {
        return has_min_access(RoleLevel::Manager, 'dashboard', $user)
            ? AccessResponse::allow() : AccessResponse::deny(Policy::forbiddenMessage);
    }
}
