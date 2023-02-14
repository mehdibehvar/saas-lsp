<?php

namespace App\Core\Event\Policies;

use App\Core\User\Entities\User;
use Illuminate\Auth\Access\Response;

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
