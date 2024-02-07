<?php

namespace App\Core\Attribute\Http\Resources\Api\V1;

use App\Core\Attribute\Entities\AttributeValue;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductPropertyAttribute extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name_fa' => $this->name_fa,
            'name_en' => $this->name_en,
            'type' => $this->type,
            'value' => $this->whenPivotLoaded('core_entity_attribute_values', function () {
                $value = AttributeValue::find($this->pivot->value_id);
                return AttributeValueResource::make($value);
            }),
            'values' => AttributeValueResource::collection($this->whenLoaded('values')),
        ];
    }
}
