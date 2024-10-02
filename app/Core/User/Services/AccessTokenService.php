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
use Illuminate\Database\Eloquent\Builder;

class AccessTokenService
{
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
        return $user->currentAccessToken()
            ->update([
                'logout_at' => now(),
            ])
        ;
    }

    public function withAccessToken(User $user, string $token): static
    {
        $user->withAccessToken($token);

        return $this;
    }
}
