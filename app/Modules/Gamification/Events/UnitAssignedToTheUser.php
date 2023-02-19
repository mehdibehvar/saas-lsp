<?php

namespace App\Modules\Gamification\Events;

use App\Core\User\Entities\User;
use App\Modules\Gamification\Entities\UserUnit;

class UnitAssignedToTheUser
{
    public function __construct(public UserUnit $userUnit, public User $user)
    {
    }
}
