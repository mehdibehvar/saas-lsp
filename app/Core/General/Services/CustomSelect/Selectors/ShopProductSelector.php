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
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\Shop\Entities\Product;
use Illuminate\Database\Eloquent\Builder;

class ShopProductSelector extends BaseSelector
{
    public function getPaginateItems(int $perPage, ?string $searchKey = null): array
    {
        $data = [];
        $shopProductTable = (new Product())->getTable();
        $result = Product::search($searchKey)
            ->select(['id', 'title_fa as title'])
            ->paginate($perPage);
        foreach ($result->items() as $product) {
            $data[] = [
                'key' => "{$shopProductTable}{$this->keySeparator}{$product->id}",
                'value' => "{$this->prefix}{$this->valueSeparator}{$product->title}",
            ];
        }

        return $data;
    }

    public function getDefaultItems(array $defaults): array
    {
        $shopProductTable = (new Product())->getTable();
        $data = [];
        $result = Product::query()
            ->select(['id as key', 'title_fa as value'])
            ->whereIn('id', $defaults)
            ->pluck('value', 'key')
            ->toArray();

        foreach ($result as $key => $value) {
            $data["{$shopProductTable}{$this->keySeparator}{$key}"] = "{$this->prefix}{$this->valueSeparator}{$value}";
        }

        return $data;
    }

    public function findUserIds(array $ids): array
    {
        $shopProductTable = (new Product())->getTable();

        return Cart::query()
            ->select(['user_id'])
            ->where('status', '=', CartStatus::PAID)
            ->whereHas('items', static function (Builder $query) use ($shopProductTable, $ids): void {
                $query->where('entity_type', '=', $shopProductTable)
                    ->whereIn('entity_id', $ids);
            })
            ->distinct()
            ->pluck('user_id')
            ->toArray();
    }

    public function findUserInfo(array $ids): array
    {
        $shopProductTable = (new Product())->getTable();

        return User::query()
            ->whereHas('cards', static function (Builder $query) use ($ids, $shopProductTable): void {
                $query->where('status', '=', CartStatus::PAID)
                    ->whereHas('items', static function (Builder $query) use ($shopProductTable, $ids): void {
                        $query->where('entity_type', '=', $shopProductTable)
                            ->whereIn('entity_id', $ids);
                    });
            })
            ->distinct()
            ->get(['id', 'email', 'mobile', 'username', 'display_name', 'real_name'])
            ->toArray();
    }
}
