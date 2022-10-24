<?php

namespace App\Adapters;

class UserAdapter
{
    public static function authenticatedUser(string $guard = ''): \Illuminate\Contracts\Auth\Authenticatable|null
    {
        return auth($guard)->user();
    }
}
