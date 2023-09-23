<?php

namespace App\Modules\Dashboard\Policies;

use App\Core\User\Contracts\Policy;

class DashboardPolicy extends Policy
{
    protected string $module = 'dashboard';
}
