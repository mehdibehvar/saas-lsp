<?php

namespace App\Modules\Shop\Http\Resources\Api\V1;

use App\Core\Attribute\Http\Resources\Api\V1\AttributeResource;
use App\Core\Attribute\Http\Resources\Api\V1\AttributeValueResource;
use Illuminate\Http\Resources\Json\JsonResource;

class VariantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'product_id'=> $this->product_id,
            'attribute_id'=> $this->attribute_id,
            'attribute_value_id'=> $this->attribute_value_id,
            'attribute' => AttributeResource::make($this->whenLoaded('attribute')),
            'value' => AttributeValueResource::make($this->whenLoaded('value')),
            'price' => $this->price,
            'price_percent' => $this->price_percent,
            'inventory'=> $this->inventory,
            'min_buy'=> $this->min_buy,
            'max_buy'=> $this->max_buy,
        ];
    }
}
