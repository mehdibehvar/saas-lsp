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

namespace App\Core\General\Services\CustomSelect\Selectors;

use App\Core\General\Services\CustomSelect\Contracts\BaseSelector;
use App\Core\User\Entities\User;

class UserOfTheLastThirtyDays extends BaseSelector
{
    public static array $data = [
        'key'   => 'users_of_the_last_thirty_days',
        'value' => 'کاربران سی روز اخیر',
    ];

    public function getPaginateItems(int $perPage, ?string $searchKey = null): array
    {
        return self::$data;
    }

    public function getDefaultItems(array $defaults): array
    {
        return [self::$data['key'] => self::$data['value']];
    }

    public function findUserIds(array $ids): array
    {
        return User::query()
            ->select(['id'])
            ->whereDate('created_at', '>=', now()->subDays(30))
            ->distinct()
            ->pluck('id')
            ->toArray()
        ;
    }

    public function findUserInfo(array $ids,$chanels): array
    {
        $users = [];
        if (in_array('email', $chanels) && in_array('sms', $chanels)) {
            $users = User::query()
                ->whereDate('created_at', '>=', now()->subDays(30))
                ->distinct()
                ->get(['id', 'email', 'mobile'])->makeHidden('full_name')
                ->toArray();
        } elseif (in_array('email', $chanels)) {
            $users =  User::whereNotNull('email')->whereDate('created_at', '>=', now()->subDays(30))
                ->distinct()
                ->get(['id', 'email', 'mobile'])->makeHidden('full_name')
                ->toArray();
        } elseif (in_array('sms', $chanels)) {
            $users =  User::whereNotNull('mobile')->whereDate('created_at', '>=', now()->subDays(30))
                ->distinct()
                ->get(['id', 'email', 'mobile'])->makeHidden('full_name')
                ->toArray();
        }

        return  $users;
    }
}
