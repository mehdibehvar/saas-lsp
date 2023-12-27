<?php

namespace App\Core\Location\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Location\Entities\Province;
use App\Core\Location\Http\Transformers\V3\Client\CountryTransformer;

class ProvinceTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'country',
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

    public function includeCountry(Province $province): Item
    {
        $country = $province->country;

        return $this->item($country, new CountryTransformer($this->request), 'country');
    }

}
