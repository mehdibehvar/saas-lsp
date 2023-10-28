<?php

namespace App\Core\Term\Http\Resources\API\V1;

use App\Core\Term\Entities\Term;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read Term $resource
 */
class TermResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'=> $this->resource->id,
            'type' => $this->resource->type,
            'slug' => $this->resource->slug,
            'name_en' => $this->resource->name_en,
            'name_fa' => $this->resource->name_fa,
        ];
    }

    public function with($request)
    {
        return [
            'success' => true
        ];
    }
}
