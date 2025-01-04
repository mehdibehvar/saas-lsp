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

use App\Services\Tax;
use App\Transformers\PriceTransformer;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

class SuggestedItem implements Arrayable
{
    private SuggestedItemsCostDetails $total;

    public function __construct(
        public readonly int $enrollmentsCount,
        public readonly string $fullName,
        public readonly string $mobile,
        public readonly int $daysWithUs,
        public readonly Collection $products,
        private PriceTransformer $priceTransformer,
        private Tax $tax,
    ) {
        $totals = $this->calculateTotals($products);

        $this->total = new SuggestedItemsCostDetails(
            $products->count(),
            $this->priceTransformer->transform($totals['totalPrice']),
            $this->priceTransformer->transform($totals['priceVat']),
            $this->priceTransformer->transform($totals['priceWithTax'])
        );
    }

    private function calculateTotals(Collection $products): array
    {
        $totalPrice = collect($products)->sum('price.main');
        $priceVat = $this->tax->getAmountVat($totalPrice);
        $priceWithTax = $totalPrice + $priceVat;

        return [
            'totalPrice' => $totalPrice,
            'priceVat' => $priceVat,
            'priceWithTax' => $priceWithTax,
        ];
    }

    public function toArray(): array
    {
        return [
            'enrollments_count' => $this->enrollmentsCount,
            'full_name' => $this->fullName,
            'mobile' => $this->mobile,
            'days_with_us' => $this->daysWithUs,
            'products' => $this->products,
            'total' => $this->total,
        ];
    }
}
