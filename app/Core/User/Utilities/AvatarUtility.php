<?php

namespace App\Core\User\Utilities;

use App\Core\User\Entities\User;

class AvatarUtility
{
    public static function user(User $user): string
    {
        return !is_null($user->avatar_url)
            ? $user->avatar_url
            : asset('img/gravatar.jpeg');
    }
}
