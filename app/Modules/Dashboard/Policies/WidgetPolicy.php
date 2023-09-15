<?php

namespace App\Modules\Dashboard\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;

class WidgetPolicy
{
    public function manage(User $user)
    {
        return $user->hasPosition('platform_owner')
            ? AccessResponse::allow() : AccessResponse::deny(Policy::forbiddenMessage);
    }
}
