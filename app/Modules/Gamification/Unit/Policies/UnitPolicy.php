<?php

namespace App\Modules\Gamification\Unit\Policies;

use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;

class UnitPolicy extends Policy
{
    protected string $module = 'gamification';

    protected function isOwner(User $user, Model $entity): bool
    {
        return false;
    }
}
