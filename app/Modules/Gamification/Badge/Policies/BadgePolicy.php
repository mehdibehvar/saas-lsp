<?php

namespace App\Modules\Gamification\Badge\Policies;

use App\Core\User\Contracts\Policy;

class BadgePolicy extends Policy
{
    protected string $module = 'gamification';
}
