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

namespace App\Modules\HR\Shared\Utilities;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class EmployeePositionUtility
{
    private const SIMPLE_USER_KEY = 'user_%d_is_simple_user';

    public static function isUserAnSimpleUser(?User $user): bool
    {
        if (null === $user) {
            return false;
        }

        return Employee::active()
            ->whereHas('position', static function (Builder $query): void {
                $query->where('name_en', '=', 'user')
                    ->orWhere('name_en', '=', 'employee')
                ;
            })
            ->where('user_id', $user->id)
            ->exists()
        ;
    }

    public static function isUserAnOfficialUser(?User $user): bool
    {
        if (null === $user) {
            return false;
        }

        return Employee::active()
            ->whereHas('position', static function (Builder $query): void {
                $query
                    ->where('name_en', '!=', 'user')
                    ->where('name_en', '!=', 'employee')
                ;
            })
            ->where('user_id', $user->id)
            ->exists()
        ;
    }

    public static function isCurrentUserAnSimpleUser(): bool
    {
        $user               = Auth::user();
        $key = self::generateKey((int) $user->id);
        $isUserAnSimpleUser = Cache::get($key);
        if (null !== $isUserAnSimpleUser) {
            return $isUserAnSimpleUser;
        }

        $isUserAnSimpleUser = EmployeePositionUtility::isUserAnSimpleUser($user);
        $isUserAnSimpleUser && Cache::put($key, true, now()->addHour());

        return $isUserAnSimpleUser;
    }

    public static function clearSimpleUserCache(int $userId): void
    {
        Cache::forget(self::generateKey($userId));
    }

    private static function generateKey(int $userId): string
    {
        return sprintf(self::SIMPLE_USER_KEY, $userId);
    }
}
