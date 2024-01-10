<?php

namespace App\Modules\Gamification\Gift\Policies;

use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\Gamification\Gift\Entities\Gift;

class GiftPolicy extends Policy
{
    protected string $module = 'gamification';

    protected function isOwner(User $user, BaseModel $entity): bool
    {
        /** @var Gift $entity */
        return $entity->creator_id == $user->id;
    }
}
