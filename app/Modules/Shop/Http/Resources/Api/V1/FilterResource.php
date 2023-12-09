<?php

namespace App\Modules\Shop\Http\Resources\Api\V1;

use App\Core\Attribute\Http\Resources\Api\V1\AttributeResource;
use App\Core\Term\Http\Resources\API\V1\TermResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FilterResource extends JsonResource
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
            'attributes' => AttributeResource::collection($this['attributes']),
            'categories'=> TermResource::collection($this['categories']),
            'min_price' => $this['min_price'] === null ? 0 : $this['min_price'],
            'max_price' => $this['max_price'] === null ? 0 : $this['max_price'],
        ];
    }

}
