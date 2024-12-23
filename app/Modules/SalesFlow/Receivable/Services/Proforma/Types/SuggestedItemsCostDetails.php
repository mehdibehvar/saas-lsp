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

namespace App\Modules\SalesFlow\Receivable\Services\Proforma\Types;

use Illuminate\Contracts\Support\Arrayable;

class SuggestedItemsCostDetails implements Arrayable
{
    public function __construct(
        public readonly int $count,
        public readonly array $totalPrice,
        public readonly array $totalTaxValue,
        public readonly array $totalPriceWithTax,
    ) {
    }


    public function toArray(): array
    {
        return [
            'count' => $this->count,
            'total_price' => $this->totalPrice,
            'total_price_value' => $this->totalTaxValue,
            'total_price_with_tax' => $this->totalPriceWithTax,
        ];
    }
}
