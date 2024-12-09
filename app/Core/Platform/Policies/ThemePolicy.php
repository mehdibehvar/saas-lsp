<?php

namespace App\Core\Platform\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Platform\Entities\Theme;
use App\Core\User\Entities\User;

// TODO: develop ThemePolicy.
class ThemePolicy
{
    public function viewAny(User $user): AccessResponse
    {
        // return AccessResponse::deny('message');
        return AccessResponse::allow();
    }

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Theme $topic): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function toggleActiveTheme(User $user, Theme $topic): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Theme $topic): AccessResponse
    {
        return AccessResponse::allow();
    }
}
