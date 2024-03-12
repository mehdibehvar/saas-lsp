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
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Builder;

class PositionSelector extends BaseSelector
{
    public function getPaginateItems(int $perPage, ?string $searchKey = null): array
    {
        $data          = [];
        $positionTable = (new Position())->getTable();
        $result        = Position::search($searchKey)
            ->select(['id', 'name_fa as title'])
            ->paginate($perPage)
        ;
        foreach ($result->items() as $position) {
            $data[] = [
                'key'   => "{$positionTable}{$this->keySeparator}{$position->id}",
                'value' => "{$this->prefix}{$this->valueSeparator}{$position->title}",
            ];
        }

        return $data;
    }

    public function getDefaultItems(array $defaults): array
    {
        $positionTable = (new Position)->getTable();
        $data   = [];
        $result = Position::query()
            ->select(['id as key', 'name_fa as value'])
            ->whereIn('id', $defaults)
            ->pluck('value', 'key')
            ->toArray();

        foreach ($result as $key => $value) {
            $data["{$positionTable}{$this->keySeparator}{$key}"] = "{$this->prefix}{$this->valueSeparator}{$value}";
        }

        return $data;
    }

    public function findUserIds(array $ids): array
    {
        $positionTable = (new Position)->getTable();
        $employeeTable = (new Employee)->getTable();

        return Employee::active()
            ->select(['user_id'])
            ->join($positionTable, "{$positionTable}.id", '=', "{$employeeTable}.position_id")
            ->where(static function (Builder $query) use ($ids): void {
                $jsonPositionIds = json_encode($ids);
                $query->whereIn('position_id', $ids)
                    ->orWhereRaw("JSON_OVERLAPS(other_positions, '{$jsonPositionIds}')")
                ;
            })
            ->distinct()
            ->pluck('user_id')
            ->toArray()
        ;
    }

    public function findUserInfo(array $ids,$chanels): array
    {
        $positionTable = (new Position)->getTable();
        $employeeTable = (new Employee)->getTable();

        $users = [];
        if (in_array('email', $chanels) && in_array('sms', $chanels)) {
            $users = User::whereHas('employee',function ($query) use ($ids,$positionTable,$employeeTable) {
                $query->join($positionTable, "{$positionTable}.id", '=', "{$employeeTable}.position_id")
                    ->where(static function (Builder $query) use ($ids): void {
                        $jsonPositionIds = json_encode($ids);
                        $query->whereIn('position_id', $ids)
                            ->orWhereRaw("JSON_OVERLAPS(other_positions, '{$jsonPositionIds}')");});
            })->get(['id','email','mobile'])->makeHidden('full_name')->toArray();
        } elseif (in_array('email', $chanels)) {
            $users =  User::whereNotNull('email')->whereHas('employee',function ($query) use ($ids,$positionTable,$employeeTable) {
                $query->join($positionTable, "{$positionTable}.id", '=', "{$employeeTable}.position_id")
                    ->where(static function (Builder $query) use ($ids): void {
                        $jsonPositionIds = json_encode($ids);
                        $query->whereIn('position_id', $ids)
                            ->orWhereRaw("JSON_OVERLAPS(other_positions, '{$jsonPositionIds}')");});
            })->get(['id','email','mobile'])->makeHidden('full_name')->toArray();
        } elseif (in_array('sms', $chanels)) {
            $users =  User::whereNotNull('mobile')->whereHas('employee',function ($query) use ($ids,$positionTable,$employeeTable) {
                $query->join($positionTable, "{$positionTable}.id", '=', "{$employeeTable}.position_id")
                    ->where(static function (Builder $query) use ($ids): void {
                        $jsonPositionIds = json_encode($ids);
                        $query->whereIn('position_id', $ids)
                            ->orWhereRaw("JSON_OVERLAPS(other_positions, '{$jsonPositionIds}')");});
            })->get(['id','email','mobile'])->makeHidden('full_name')->toArray();
        }
        return  $users;

    }
}
