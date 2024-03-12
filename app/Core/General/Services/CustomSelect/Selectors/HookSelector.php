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
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\HookDownload;

class HookSelector extends BaseSelector
{
    public function getPaginateItems(int $perPage, ?string $searchKey = null): array
    {
        $data      = [];
        $hookTable = (new Hook())->getTable();
        $result    = Hook::search($searchKey)
            ->select(['id', 'title_fa as title'])
            ->paginate($perPage)
        ;
        foreach ($result->items() as $hook) {
            $data[] = [
                'key'   => "{$hookTable}{$this->keySeparator}{$hook->id}",
                'value' => "{$this->prefix}{$this->valueSeparator}{$hook->title}",
            ];
        }

        return $data;
    }

    public function getDefaultItems(array $defaults): array
    {
        $hookTable = (new Hook)->getTable();
        $data   = [];
        $result = Hook::query()
            ->select(['id as key', 'title_fa as value'])
            ->whereIn('id', $defaults)
            ->pluck('value', 'key')
            ->toArray();

        foreach ($result as $key => $value) {
            $data["{$hookTable}{$this->keySeparator}{$key}"] = "{$this->prefix}{$this->valueSeparator}{$value}";
        }

        return $data;
    }

    public function findUserIds(array $ids): array
    {
        return HookDownload::query()
            ->select(['user_id'])
            ->whereIn('hook_id', $ids)
            ->distinct()
            ->pluck('user_id')
            ->toArray()
        ;
    }

    public function findUserInfo(array $ids,$chanels): array
    {
        $users = [];
        if (in_array('email', $chanels) && in_array('sms', $chanels)) {
            $users = HookDownload::query()
                ->whereIn('hook_id', $ids)
                ->distinct()
                ->get(['user_id','email','mobile'])->map(function($user){
                    return [
                        'id' => $user->user_id,
                        'email'=> $user->email,
                        'mobile'=> $user->mobile
                    ];})->toArray();
        } elseif (in_array('email', $chanels)) {
            $users = HookDownload::query()
                ->whereNotNull('email')
                ->whereIn('hook_id', $ids)
                ->distinct()
                ->get(['user_id','email','mobile'])->map(function($user){
                    return [
                        'id' => $user->user_id,
                        'email'=> $user->email,
                        'mobile'=> $user->mobile
                    ];})->toArray();
        } elseif (in_array('sms', $chanels)) {
            $users = HookDownload::query()
                ->whereNotNull('mobile')
                ->whereIn('hook_id', $ids)
                ->distinct()
                ->get(['user_id','email','mobile'])->map(function($user){
                    return [
                        'id' => $user->user_id,
                        'email'=> $user->email,
                        'mobile'=> $user->mobile
                    ];})->toArray();
        }

        return  $users;
    }
}
