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

namespace App\Core\Notify\Services\MassNotification\Batches;

use App\Core\Notify\Services\MassNotification\Contracts\Batch;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\Shop\Entities\Product;
use Illuminate\Database\Eloquent\Builder;

class ShopProductBatch implements Batch
{
    public function findUserIds(array $ids): array
    {
        $shopProductTable = (new Product())->getTable();

        return Cart::query()
            ->select(['user_id'])
            ->where('status', '=', CartStatus::PAID)
            ->whereHas('items', static function (Builder $query) use ($shopProductTable, $ids): void {
                $query->where('entity_type', '=', $shopProductTable)
                    ->whereIn('entity_id', $ids)
                ;
            })
            ->distinct()
            ->pluck('user_id')
            ->toArray()
        ;
    }
}
