<?php

namespace App\Modules\Gamification\Badge\Policies;

use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;

class BadgePolicy extends Policy
{
    protected string $module = 'gamification';

    protected function isOwner(User $user, Model $entity): bool
    {
        return false;
    }
}
