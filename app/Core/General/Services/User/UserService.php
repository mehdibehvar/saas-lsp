<?php

namespace App\Core\General\Services\User;

use App\Core\User\Entities\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class UserService
{
    public function user($guard = null): Authenticatable|null
    {
        if (!auth()->check() && !App::isProduction()) {
            return User::first();
        }
        return current_user();
    }

    public function userId($guard = null): int
    {
        if (!auth()->check() and !App::isProduction()) {
            return User::first()->id;
        }
        return current_user()->id;
    }

    public function logout(): void
    {
        current_user()?->tokens()->delete();
        if (isset($_COOKIE['token'])) {
            unset($_COOKIE['token']);
        }
    }

    public function loginUsingId(int $id, string $guard = null): Authenticatable|bool
    {
        return Auth::guard($guard)->loginUsingId($id);
    }

    public function findByMobileAndEmail(string $mobile, string $email): ?User
    {
        return User::where('mobile', $mobile)
            ->where('email', $email)->first();
    }

    public function find(int $id): ?User
    {
        return User::find($id);
    }
}
