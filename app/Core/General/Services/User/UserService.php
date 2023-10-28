<?php

namespace App\Core\General\Services\User;

use App\Core\User\Entities\User;
use App\Core\User\Http\Filters\UsersFilter;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
//TODO refactor this
class UserService
{
    public function user($guard = null): Authenticatable|null
    {
        if (!(auth()->check() or auth('sanctum')->check()) && !App::isProduction()) {
            return null;
        }
        return Auth::guard($guard)->user() ?? Auth::guard('sanctum')->user();
    }

    public function userId($guard = null): ?int
    {
        if (!(auth()->check() or auth('sanctum')->check()) and !App::isProduction()) {
            return null;
        }
        return Auth::guard($guard)->user()->id ?? (Auth::guard('sanctum')->user()->id ?? null);
    }

    public function logout(): void
    {
        Auth::guard()->logout();
    }

    public function loginUsingId(int $id, bool $remember = false, string $guard = null): Authenticatable|bool
    {
        return Auth::guard($guard)->loginUsingId($id, $remember);
    }

    public function findByMobileAndEmail(string $mobile, string $email): ?User
    {
        return User::where('mobile', $mobile)
            ->where('email', $email)->first();
    }

    public function find($keyword, array $with = []): ?User
    {
        $usersFilter = new UsersFilter();
        return $usersFilter
            ->with($with)
            ->cloneQuery()
            ->where(function ($query) use ($keyword) {
                $query
                    ->orWhere('slug', $keyword)
                    ->orWhere('username', $keyword)
                    ->orWhere('id', $keyword);
            })
            ->first();
    }

    public function findBySlug($slug, array $with = []): ?User
    {
        return User::query()
            ->with($with)
            ->where('slug', $slug)
            ->first();
    }
}
