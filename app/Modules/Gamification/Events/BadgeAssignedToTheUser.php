<?php

namespace App\Modules\Gamification\Events;

use App\Core\User\Entities\User;
use App\Modules\Gamification\Entities\Badge;

class BadgeAssignedToTheUser
{
    public function __construct(public Badge $badge, public User $user)
    {
    }
}
