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

namespace App\Core\Brand\Http\Transformers\V3\Client;

use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;
use App\Core\Brand\Entities\Brand;
use App\Core\Location\Http\Transformers\V3\Client\CityTransformer;
use App\Core\Location\Http\Transformers\V3\Client\CountryTransformer;
use App\Core\Location\Http\Transformers\V3\Client\ProvinceTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class BrandTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'user',
        'country',
        'province',
        'city',
        'attachments',
    ];

    /** You can un-comment fields that want never present:
     * 'name_en',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'name_en',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'name_en',
     * ];*/
    public function includeUser(Brand $brand): Item
    {
        $user = $brand->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

    public function includeCountry(Brand $brand): Item
    {
        $country = $brand->country;

        return $this->item($country, new CountryTransformer($this->request), 'country');
    }

    public function includeProvince(Brand $brand): Item
    {
        $province = $brand->province;

        return $this->item($province, new ProvinceTransformer($this->request), 'province');
    }

    public function includeCity(Brand $brand): Item
    {
        $city = $brand->city;

        return $this->item($city, new CityTransformer($this->request), 'city');
    }

    public function includeAttachments(Brand $brand): Collection
    {
        $attachments = $brand->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }
}
