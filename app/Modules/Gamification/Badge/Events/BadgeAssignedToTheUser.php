<?php

namespace App\Modules\Gamification\Badge\Events;

use App\Core\User\Entities\User;
use App\Modules\Gamification\Badge\Entities\Badge;

class BadgeAssignedToTheUser
{
    public function __construct(public Badge $badge, public User $user)
    {
    }
}
