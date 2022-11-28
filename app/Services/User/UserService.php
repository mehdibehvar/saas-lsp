<?php

namespace App\Services\User;

class UserService
{
    public function user($guard = null): \Illuminate\Contracts\Auth\Authenticatable|null
    {
        return auth($guard)->user();
    }

    public function userId(): int
    {
        return $this->user()->id;
    }


}
