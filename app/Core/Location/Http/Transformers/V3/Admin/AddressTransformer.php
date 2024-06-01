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

namespace App\Core\Location\Http\Transformers\V3\Admin;

use App\Core\Location\Entities\Address;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class AddressTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'user',
        'country',
        'province',
        'city',
    ];

    /** You can un-comment fields that want never present:
     * 'is_verified',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'is_verified',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'is_verified',
     * ];*/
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
