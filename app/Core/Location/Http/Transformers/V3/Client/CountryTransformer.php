<?php

namespace App\Core\Location\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Location\Entities\Country;
use App\Core\Location\Http\Transformers\V3\Client\AddressTransformer;

class CountryTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'addresses',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
	];*/

    public function includeAddresses(Country $country): Collection
    {
        $addresses = $country->addresses;

        return $this->collection($addresses, new AddressTransformer($this->request), 'addresses');
    }

}
