<?php

namespace App\Modules\Dashboard\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Modules\Dashboard\Entities\Dashboard;

class DashboardPolicy extends Policy
{
    protected string $module = 'dashboard';

    public function screen(User $user, Dashboard $dashboard)
    {
        return AccessResponse::allow();
    }
}
