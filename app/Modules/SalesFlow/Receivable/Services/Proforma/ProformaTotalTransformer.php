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

namespace App\Modules\SalesFlow\Receivable\Services\Proforma;

use App\Http\Resources\BaseResourceTransformer;
use App\Modules\Shop\Entities\Product;
use App\Services\Tax;
use App\Transformers\PriceTransformer;
use Illuminate\Support\Collection;

/**
 * @property Collection<Product> $products
 */
class ProformaTotalTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $totalPrice   = $this->resource->sum('price');
        $priceVat     = (new Tax())->getAmountVat($totalPrice);
        $priceWithTax = $totalPrice + $priceVat;

        return [
            'count'       => $this->resource->count(),
            'total_price' => (new PriceTransformer($this->request))
                ->transform($totalPrice),
            'total_tax_value' => (new PriceTransformer($this->request))
                ->transform($priceVat),
            'total_price_with_tax' => (new PriceTransformer($this->request))
                ->transform($priceWithTax),
        ];
    }
}
