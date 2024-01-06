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
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use Illuminate\Database\Eloquent\Builder;

class EmployeePositionUtility
{
    public static function isUserAnSimpleUser(?User $user): bool
    {
        if (null === $user) {
            return false;
        }

        return Employee::query()
            ->whereHas('position', static function (Builder $query): void {
                $query->where('name_en', '=', 'user')
                    ->orWhere('name_en', '=', 'employee')
                ;
            })
            ->where('user_id', $user->id)
            ->where(static function (Builder $query): void {
                $query->whereNull('ends_at')
                    ->orWhereDate('ends_at', '>', now())
                ;
            })
            ->where('status', '!=', EmployeeStatus::Exited)
            ->exists()
        ;
    }

    public static function isUserAnOfficialUser(?User $user): bool
    {
        if (null === $user) {
            return false;
        }

        return Employee::query()
            ->whereHas('position', static function (Builder $query): void {
                $query
                    ->where('name_en', '!=', 'user')
                    ->where('name_en', '!=', 'employee')
                ;
            })
            ->where('user_id', $user->id)
            ->where(static function (Builder $query): void {
                $query->whereNull('ends_at')
                    ->orWhereDate('ends_at', '>', now())
                ;
            })
            ->where('status', '!=', EmployeeStatus::Exited)
            ->exists();
    }
}
