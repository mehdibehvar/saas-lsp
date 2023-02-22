<?php

namespace App\Modules\Gamification\Gift\Events;

use App\Core\User\Entities\User;
use App\Modules\Gamification\Gift\Entities\UserGift;

class GiftUnlockedForUser
{
    public function __construct(public UserGift $userGift, public User $user)
    {
    }
}
