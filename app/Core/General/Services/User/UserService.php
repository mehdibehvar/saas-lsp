<?php

namespace App\Core\General\Services\User;

use App\Core\User\Entities\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;

class UserService
{
    public function user($guard = null): Authenticatable|null
    {
        if (!auth()->check() and (env('APP_ENV') == 'local' or env('APP_ENV') == 'dev')) {
            return User::first();
        }
        return auth($guard)->user();
    }

    public function userId($guard = null): int
    {
        if (!auth()->check() and (env('APP_ENV') == 'local' or env('APP_ENV') == 'dev')) {
            return User::first()->id;
        }
        return auth($guard)->user()->id;
    }

    public function logout(): void
    {
        auth()->logout();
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
