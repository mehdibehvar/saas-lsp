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

use App\Core\Access\Entities\Role;
use App\Core\General\Services\CustomSelect\Contracts\BaseSelector;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;

class RoleSelector extends BaseSelector
{
    public function getPaginateItems(int $perPage, ?string $searchKey = null): array
    {
        $data      = [];
        $roleTable = (new Role())->getTable();
        $result    = Role::search($searchKey)
            ->select(['id', 'name_en as title'])
            ->paginate($perPage)
        ;
        foreach ($result->items() as $role) {
            $data[] = [
                'key'   => "{$roleTable}{$this->keySeparator}{$role->id}",
                'value' => "{$this->prefix}{$this->valueSeparator}{$role->title}",
            ];
        }

        return $data;
    }

    public function getDefaultItems(array $defaults): array
    {
        $roleTable = (new Role)->getTable();
        $data   = [];
        $result = Role::query()
            ->select(['id as key', 'name_en as value'])
            ->whereIn('id', $defaults)
            ->pluck('value', 'key')
            ->toArray();

        foreach ($result as $key => $value) {
            $data["{$roleTable}{$this->keySeparator}{$key}"] = "{$this->prefix}{$this->valueSeparator}{$value}";
        }

        return $data;
    }

    public function findUserIds(array $ids): array
    {
        return User::query()
            ->select(['id'])
            ->whereHas('employee', static function (Builder $query) use ($ids): void {
                $query->whereHas('position', static function (Builder $query) use ($ids): void {
                    $jsonPositionIds = json_encode($ids);
                    $query->whereRaw("JSON_OVERLAPS(roles, '{$jsonPositionIds}')");
                });
            })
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
            ->whereHas('employee', static function (Builder $query) use ($ids): void {
                $query->whereHas('position', static function (Builder $query) use ($ids): void {
                    $jsonPositionIds = json_encode($ids);
                    $query->whereRaw("JSON_OVERLAPS(roles, '{$jsonPositionIds}')");
                });
            }) ->distinct()
            ->pluck('id')
            ->toArray();
    } elseif (in_array('email', $chanels)) {
        $users =  User::whereNotNull('email')->whereHas('employee', static function (Builder $query) use ($ids): void {
            $query->whereHas('position', static function (Builder $query) use ($ids): void {
                $jsonPositionIds = json_encode($ids);
                $query->whereRaw("JSON_OVERLAPS(roles, '{$jsonPositionIds}')");
            });
        })->distinct()
            ->pluck('id')
            ->toArray();
    } elseif (in_array('sms', $chanels)) {
        $users =  User::whereNotNull('mobile')->whereHas('employee', static function (Builder $query) use ($ids): void {
            $query->whereHas('position', static function (Builder $query) use ($ids): void {
                $jsonPositionIds = json_encode($ids);
                $query->whereRaw("JSON_OVERLAPS(roles, '{$jsonPositionIds}')");
            });
        })->distinct()
            ->pluck('id')
            ->toArray();
    }
    return  $users;
}

}
