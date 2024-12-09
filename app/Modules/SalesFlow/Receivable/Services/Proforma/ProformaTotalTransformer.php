<?php

namespace App\Modules\SalesFlow\Receivable\Services\Proforma;

use App\Http\Resources\BaseResourceTransformer;
use App\Services\Tax;
use App\Transformers\PriceTransformer;

/**
 * @property-read \Illuminate\Support\Collection<\App\Modules\Shop\Entities\Product> $products
 */
class ProformaTotalTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $totalPrice = $this->resource->sum('price');
        $priceVat = (new Tax())->getAmountVat($totalPrice);
        $priceWithTax = $totalPrice + $priceVat;

        return [
            'count' => $this->resource->count(),
            'total_price' => (new PriceTransformer($this->request))
                ->transform($totalPrice),
            'total_tax_value' => (new PriceTransformer($this->request))
                ->transform($priceVat),
            'total_price_with_tax' => (new PriceTransformer($this->request))
                ->transform($priceWithTax),
        ];
    }
}
