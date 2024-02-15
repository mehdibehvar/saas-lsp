<?php

namespace App\Modules\Portfolio\Http\Transformers\V3\Client;

use App\Core\Brand\Http\Transformers\V3\Client\BrandTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Portfolio\Entities\Portfolio;

class PortfolioTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'brand'
	];

    protected array $defaultIncludes = [
        'brand'
    ];

    public function includeBrand(Portfolio $portfolio): Item
    {
        $brand = $portfolio->brand;

        return $this->item($brand, new BrandTransformer($this->request), 'brand');
    }
}
