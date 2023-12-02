<?php

namespace App\Core\User\Utilities;

use App\Core\User\Entities\User;
use Illuminate\Support\Facades\Vite;

class AvatarUtility
{
    public static function user(User $user): string
    {
        return !is_null($user->avatar_url)
            ? $user->avatar_url
            : Vite::asset('resources/assets/img/gravatar.jpeg');
    }
}
