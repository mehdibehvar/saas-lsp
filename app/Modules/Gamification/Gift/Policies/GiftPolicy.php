<?php

namespace App\Modules\Gamification\Gift\Policies;

use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Models\Contracts\BaseModelContract;
use App\Modules\Gamification\Gift\Entities\Gift;

class GiftPolicy extends Policy
{
    protected string $module = 'gamification';

    protected function isOwner(User $user, BaseModelContract $entity): bool
    {
        /** @var Gift $entity */
        return $entity->creator_id == $user->id;
    }
}
