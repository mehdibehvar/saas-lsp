<?php

namespace App\Modules\Gamification\Unit\Events;

use App\Core\User\Entities\User;
use App\Modules\Gamification\Unit\Entities\UserUnit;

class UnitAssignedToTheUser
{
    public function __construct(public UserUnit $userUnit, public User $user)
    {
    }
}
