<?php

namespace App\Core\Attribute\Http\Resources\Api\V1;

use App\Core\User\Facades\UserService;
use Illuminate\Http\Resources\Json\JsonResource;

class AttributeResource extends JsonResource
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
            'name_fa' => $this->name_fa,
            'name_en' => $this->name_en,
            'type' => $this->type,
            'is_important' => $this->is_important,
            'icon' => $this->icon,
            'sort_order' => $this->sort_order,
            'values'=> AttributeValueResource::collection($this->whenLoaded('values'))
        ];
    }
}
