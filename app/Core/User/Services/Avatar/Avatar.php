<?php

namespace App\Core\User\Services\Avatar;

use App\Core\User\Entities\User;
use Creativeorange\Gravatar\Gravatar;
use Illuminate\Support\Facades\Vite;

class Avatar
{
    public function __construct(private readonly Gravatar $gravatar)
    {
    }

    public function getOrSetAfterResponse(User $user)
    {
        if (!is_null($user->avatar_url)) {
            return $user->avatar_url;
        }
        $this->setAfterResponse($user);

        return Vite::asset('resources/assets/img/gravatar.jpeg');
    }

    public function setAfterResponse(User $user)
    {
        if (is_null($user->email) || !is_valid_email($user->email)) {
            return;
        }

        dispatch(function () use ($user) {
            $user->avatar_url = $this->gravatar->get($user->email);
            $user->save();
        })->afterResponse();
    }
}
