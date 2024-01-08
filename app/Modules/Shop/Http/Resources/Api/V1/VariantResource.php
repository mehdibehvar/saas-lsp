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

namespace App\Modules\Shop\Http\Resources\Api\V1;

use App\Core\Attribute\Http\Resources\Api\V1\AttributeResource;
use App\Core\Attribute\Http\Resources\Api\V1\AttributeValueResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VariantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'                 => $this->id,
            'product_id'         => $this->product_id,
            'attribute_id'       => $this->attribute_id,
            'attribute_value_id' => $this->attribute_value_id,
            'attribute'          => AttributeResource::make($this->whenLoaded('attribute')),
            'value'              => AttributeValueResource::make($this->whenLoaded('value')),
            'price'              => $this->price,
            'price_percent'      => $this->price_percent,
            'inventory'          => $this->inventory,
            'min_buy'            => $this->min_buy,
            'max_buy'            => $this->max_buy,
        ];
    }
}
