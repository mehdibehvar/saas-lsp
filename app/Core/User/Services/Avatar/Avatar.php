<?php

namespace App\Core\User\Services\Avatar;

use App\Core\User\Entities\User;
use Creativeorange\Gravatar\Gravatar;

class Avatar
{
    public function __construct(private Gravatar $gravatar)
    {
    }

    public function get(User $user)
    {
        if (!is_null($user->avatar_url)) {
            return $user->avatar_url;
        }

        if (!is_null($user->email) && is_valid_email($user->email)) {
            dispatch(function () use ($user) {
                $user->avatar_url = $this->gravatar->get($user->email);
                $user->save();
            })->afterResponse();
        }

        return asset('img/gravatar.jpeg');
    }
}
