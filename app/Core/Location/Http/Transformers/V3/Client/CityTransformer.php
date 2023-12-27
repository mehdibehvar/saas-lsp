<?php

namespace App\Core\Location\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Location\Entities\City;
use App\Core\Location\Http\Transformers\V3\Client\ProvinceTransformer;

class CityTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'province',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'name',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'name',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'name',
	];*/

    public function includeProvince(City $city): Item
    {
        $province = $city->province;

        return $this->item($province, new ProvinceTransformer($this->request), 'province');
    }

}
