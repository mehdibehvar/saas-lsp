<?php

namespace App\Core\Location\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Location\Entities\Address;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Core\Location\Http\Transformers\V3\Client\CountryTransformer;
use App\Core\Location\Http\Transformers\V3\Client\ProvinceTransformer;
use App\Core\Location\Http\Transformers\V3\Client\CityTransformer;

class AddressTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'country',
		'province',
		'city',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'receiver_name',
		'is_verified',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'receiver_name',
		'is_verified',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'receiver_name',
		'is_verified',
	];*/

    public function includeUser(Address $address): Item
    {
        $user = $address->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeCountry(Address $address): Item
    {
        $country = $address->country;

        return $this->item($country, new CountryTransformer($this->request), 'country');
    }
    public function includeProvince(Address $address): Item
    {
        $province = $address->province;

        return $this->item($province, new ProvinceTransformer($this->request), 'province');
    }
    public function includeCity(Address $address): Item
    {
        $city = $address->city;

        return $this->item($city, new CityTransformer($this->request), 'city');
    }

}
