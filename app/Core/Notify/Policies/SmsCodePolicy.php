<?php

namespace App\Core\Notify\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;

class SmsCodePolicy extends Policy
{
    public function screen(User $user)
    {
        return has_min_access(RoleLevel::Author, 'marketing', $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }
}
