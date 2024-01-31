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
use App\Modules\Shop\Entities\Product;

class ShopProductSelector extends BaseSelector
{
    public function getItems(int $perPage, ?string $searchKey = null): array
    {
        $data             = [];
        $shopProductTable = (new Product())->getTable();
        $result           = Product::search($searchKey)
            ->select(['id', 'title_fa as title'])
            ->paginate($perPage)
        ;
        foreach ($result->items() as $product) {
            $data[] = [
                'key'   => "{$shopProductTable}{$this->keySeparator}{$product->id}",
                'value' => "{$this->prefix}{$this->valueSeparator}{$product->title}",
            ];
        }

        return $data;
    }
}
