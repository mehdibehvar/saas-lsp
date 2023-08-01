<?php

namespace App\Core\User\Observers;

use App\Core\User\Entities\User;

class UserObserver
{
    public function created(User $user): void
    {
        $this->completeUserInfo($user);
    }

    private function completeUserInfo(User $user): void
    {
        $user->code = $user->code ?? $user->generateCode();
        $user->username = $user->username ?? $user->getDefaultUsername();
        $user->display_name = $user->display_name ?? $user->getDefaultDisplayName();
        $user->save();
    }
}
