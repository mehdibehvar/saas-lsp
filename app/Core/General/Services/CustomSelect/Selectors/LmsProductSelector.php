<?php

declare(strict_types=1);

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
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;

class LmsProductSelector extends BaseSelector
{
    public function getPaginateItems(int $perPage, ?string $searchKey = null): array
    {
        $data = [];
        $lmsProductTable = (new Product())->getTable();
        $result = Product::search($searchKey)
            ->select(['id', 'title'])
            ->paginate($perPage);
        foreach ($result->items() as $product) {
            $data[] = [
                'key' => "{$lmsProductTable}{$this->keySeparator}{$product->id}",
                'value' => "{$this->prefix}{$this->valueSeparator}{$product->title}",
            ];
        }

        return $data;
    }

    public function getDefaultItems(array $defaults): array
    {
        $courseTable = (new Product())->getTable();
        $data = [];
        $result = Product::query()
            ->select(['id as key', 'title as value'])
            ->whereIn('id', $defaults)
            ->pluck('value', 'key')
            ->toArray();

        foreach ($result as $key => $value) {
            $data["{$courseTable}{$this->keySeparator}{$key}"] = "{$this->prefix}{$this->valueSeparator}{$value}";
        }

        return $data;
    }

    public function findUserIds(array $ids): array
    {
        $lmsProductTable = (new Product())->getTable();

        return Enrollment::query()
            ->select(['user_id'])
            ->has('entity')
            ->where('entity_type', '=', $lmsProductTable)
            ->whereIn('entity_id', $ids)
            ->distinct()
            ->pluck('user_id')
            ->toArray();
    }

    public function findUserInfo(array $ids): array
    {
        $lmsProductTable = (new Product())->getTable();

        return User::query()
            ->whereHas('enrollments', function ($query) use ($lmsProductTable, $ids) {
                $query->where('entity_type', '=', $lmsProductTable)
                    ->whereIn('entity_id', $ids);
            })
            ->get(['id', 'email', 'mobile', 'username', 'display_name', 'real_name'])
            ->toArray();
    }
}
