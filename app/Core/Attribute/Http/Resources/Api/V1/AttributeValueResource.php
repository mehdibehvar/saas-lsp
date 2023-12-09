<?php

namespace App\Core\Attribute\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttributeValueResource extends JsonResource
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
            'attribute_id'=> $this->attribute_id,
            'value_fa' => $this->value_fa,
            'value_en' => $this->value_en,
            'icon' => $this->class_icon,
            'color_code' => $this->color_code,
        ];
    }
}
