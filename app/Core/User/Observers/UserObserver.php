<?php

namespace App\Core\User\Observers;

use App\Core\User\Entities\User;

class UserObserver
{
    public function created(User $user)
    {
        $user->code = $user->code ?? $user->generateCode();
        $user->username = $user->username ?? $user->getDefaultUsername();
        $user->display_name = $user->display_name ?? $user->getDefaultDisplayName();
        $user->save();
    }
}
