<?php

namespace App\Services\User;

use Illuminate\Contracts\Auth\Authenticatable;

class UserService
{
    public function user($guard = null): Authenticatable|null
    {
        return auth($guard)->user();
    }

    public function userId($guard = null): int
    {
        return auth($guard)->user()->id;
    }

    public function logout(): void
    {
        auth()->logout();
    }

    public function loginUsingId(int $id, string $guard = null): Authenticatable|bool
    {
        return auth($guard)->loginUsingId($id);
    }
}
