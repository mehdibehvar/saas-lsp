<?php

declare(strict_types=1);

namespace App\Core\Brand\Http\Transformers\V3\Admin;

use App\Core\Brand\Entities\BrandContactInfo;
use App\Core\Brand\Http\Transformers\V3\Client\BrandTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class BrandContactInfoTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'brand',
    ];

    protected array $defaultIncludes = [
        'brand',
    ];

    public function includeBrand(BrandContactInfo $brandContactInfo): Item
    {
        $brand = $brandContactInfo->brand;

        return $this->item($brand, new BrandTransformer($this->request), 'brand');
    }
}
