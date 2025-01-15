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

        return self::userIsSimple($user);
    }

    public static function isUserAnOfficialUser(?User $user): bool
    {
        if (null === $user) {
            return false;
        }

        return !self::userIsSimple($user);
    }

    public static function isCurrentUserAnSimpleUser(): bool
    {
        return self::userIsSimple(Auth::user());
    }

    public static function clearSimpleUserCache(int $userId): void
    {
        Cache::forget(self::generateKey($userId));
    }

    private static function generateKey(int $userId): string
    {
        return sprintf(self::SIMPLE_USER_KEY, $userId);
    }

    private static function userIsSimple(User $user): bool
    {
        $key = self::generateKey($user->id);
        $isSimple = Cache::get($key);
        if (null !== $isSimple) {
            return $isSimple;
        }

        $isSimple = Employee::active()
            ->whereHas('position', static function (Builder $query): void {
                $query->where('name_en', '=', 'user')
                    ->orWhere('name_en', '=', 'employee')
                ;
            })
            ->where('user_id', $user->id)
            ->exists()
        ;

        Cache::put($key, $isSimple, now()->addHour());

        return $isSimple;
    }
}
