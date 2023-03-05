<?php

namespace App\Core\Platform\Event\Policies;

use App\Core\User\Entities\User;
use Illuminate\Auth\Access\Response;

// TODO: develop EventPolicy.
class EventPolicy
{
    public function viewAny(User $user)
    {
        return Response::allow();
    }

    public function fetch(User $user)
    {
        return Response::allow();
    }
}
