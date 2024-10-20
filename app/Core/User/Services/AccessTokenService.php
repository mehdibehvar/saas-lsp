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

namespace App\Core\User\Services;

use App\Core\User\Entities\PersonalAccessToken;
use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\AuthUtilities;
use App\Core\User\Services\Auth\Contracts\AuthConfig;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class AccessTokenService
{
    public function __construct(
        private readonly Request $request
    ) {
    }

    public function isLoginLimitExceeded(
        User $user,
        int $loginLimitationCount,
        ?string $fingerprint = null
    ): bool {
        if ($loginLimitationCount <= 0) {
            return false;
        }

        $accessTokenCount = PersonalAccessToken::query()
            ->selectRaw('count(distinct coalesce(fingerprint, id)) as total_count')
            ->whereNull('logout_at')
            ->where('tokenable_type', '=', $user->getMorphClass())
            ->where('tokenable_id', '=', $user->id)
            ->whereHas('tokenable', function (Builder $query) {
                $query->where(function (Builder $query) {
                    $query->doesntHave('employee')
                        ->orWhereHas('employee', function (Builder $query) {
                            $query->whereHas('position', function (Builder $query) {
                                $query->whereIn('name_en', ['user', 'employee']);
                            });
                        });
                });
            })
            ->when(null !== $fingerprint, static function (Builder $query) use ($fingerprint): void {
                $query->where('fingerprint', '!=', $fingerprint);
            })
            ->first()
            ?->total_count ?? 0
        ;

        return $accessTokenCount >= $loginLimitationCount;
    }

    public function getLoginLimitationCount(): int
    {
        return (int) setting('login_limitation_count', 0);
    }

    public function logout(User $user): bool
    {
        $accessToken = $user->currentAccessToken();
        if ($accessToken instanceof PersonalAccessToken && null === $accessToken->logout_at) {
            $accessToken->update(
                [
                    'logout_at' => now(),
                ]
            );
        }

        if (AuthUtilities::hasWebRoute() && $this->request->session()) {
            Cookie::forget('token');
            $this->request->session()->invalidate();
        }

        return !Auth::guard(AuthConfig::$authGuard)->check();
    }

    public function withAccessToken(User $user, string $token): static
    {
        $user->withAccessToken($token);

        return $this;
    }

    public function isValid(?PersonalAccessToken $accessToken, User $user): bool
    {
        if (null === $accessToken || null !== $accessToken->logout_at) {
            return false;
        }

        if ($this->isExpired($accessToken)) {
            return false;
        }

        return $this->belongsToUser($accessToken, $user);
    }

    private function isExpired(PersonalAccessToken $accessToken): bool
    {
        return null !== $accessToken->expires_at && $accessToken->expires_at->isPast();
    }

    private function belongsToUser(PersonalAccessToken $accessToken, User $user): bool
    {
        return $accessToken->tokenable_type === $user->getMorphClass()
            && $accessToken->tokenable_id   === $user->id
            && $accessToken->name           === config('sanctum.token_name');
    }
}
