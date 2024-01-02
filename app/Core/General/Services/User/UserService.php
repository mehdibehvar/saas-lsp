<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\General\Services\User;

use App\Core\User\Entities\User;
use App\Core\User\Http\Filters\UsersFilter;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;

// TODO refactor this
class UserService
{
    public function check(string $guard = null): bool
    {
        return Auth::guard($guard)->check();
    }

    public function user(string $guard = null): null|Authenticatable
    {
        if (!(auth()->check() || auth('sanctum')->check())) {
            return null;
        }

        return Auth::guard($guard)->user() ?? Auth::guard('sanctum')->user();
    }

    public function userId(string $guard = null): ?int
    {
        if (!(auth()->check() || auth('sanctum')->check())) {
            return null;
        }

        return Auth::guard($guard)->id() ?? Auth::guard('sanctum')->id();
    }

    public function logout(): void
    {
        Auth::guard()->logout();
    }

    public function loginUsingId(int $userId, bool $remember = false, string $guard = null): Authenticatable|bool
    {
        return Auth::guard($guard)->loginUsingId($userId, $remember);
    }

    public function findByMobileAndEmail(string $mobile, string $email): ?User
    {
        return User::query()
            ->where('mobile', $mobile)
            ->where('email', $email)
            ->first()
        ;
    }

    public function find($keyword, array $with = []): ?User
    {
        $usersFilter = new UsersFilter();

        return $usersFilter
            ->with($with)
            ->cloneQuery()
            ->where(static function ($query) use ($keyword): void {
                $query
                    ->orWhere('slug', $keyword)
                    ->orWhere('username', $keyword)
                    ->orWhere('id', $keyword)
                ;
            })
            ->first()
        ;
    }
}
