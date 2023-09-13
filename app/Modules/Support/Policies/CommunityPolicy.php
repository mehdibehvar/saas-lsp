<?php

namespace App\Modules\Support\Policies;

use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;

class CommunityPolicy extends Policy
{
    protected string $module = 'support';

    protected function isOwner(User $user, Model $entity): bool
    {
        return false;
    }
}
