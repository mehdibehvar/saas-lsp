<?php

namespace App\Core\Brand\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Brand\Entities\BrandContactInfo;

class BrandContactInfoTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'brand',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'type',
		'title',
		'order',
		'brand_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'type',
		'title',
		'order',
		'brand_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'type',
		'title',
		'order',
		'brand_id',
	];*/

    public function includeBrand(BrandContactInfo $brandContactInfo): Item
    {
        $brand = $brandContactInfo->brand;

        return $this->item($brand, new BrandTransformer($this->request), 'brand');
    }

}
