<?php

namespace App\Core\Platform\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;

class PlatformPolicy extends Policy
{
    protected string $module = 'platform';

    public function moduleSettings(User $user): AccessResponse
    {
        $currentModule = request('module');

        if (in_array($currentModule, ['platform', 'platform.services'])) {
            return $user->hasPosition('platform_owner')
                ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
        }

        return has_min_access(RoleLevel::Manager, $currentModule, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }
}
