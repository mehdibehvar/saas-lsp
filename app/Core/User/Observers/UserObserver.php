<?php

namespace App\Core\User\Observers;

use App\Core\User\Entities\User;
use App\Core\User\Services\UserSlugService;

class UserObserver
{
    public function creating(User $user): void
    {
        $user->code = $user->code ?? $user->generateCode();

        if (is_null($user->slug)) {
            $userSlugService = app(UserSlugService::class);
            $user->slug      = $userSlugService->make($user);
        }
    }
}
