<?php

namespace App\Core\BI\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Core\BI\Entities\Dashboard;

class DashboardPolicy extends Policy
{
    protected string $module = 'dashboard';

    public function screen(User $user, Dashboard $dashboard)
    {
        if (!in_array($user->id, $dashboard->allowed_users) && !in_array($user->position?->name_en, $dashboard->allowed_roles)) {
            return AccessResponse::deny(static::forbiddenMessage);
        }

        return AccessResponse::allow();
    }

    public function pin(User $user, Dashboard $dashboard)
    {
        return $this->screen($user, $dashboard);
    }
}
