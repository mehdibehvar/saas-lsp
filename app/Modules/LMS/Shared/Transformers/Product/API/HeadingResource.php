<?php

namespace App\Modules\LMS\Shared\Transformers\Product\API;

use Illuminate\Http\Resources\Json\JsonResource;

class HeadingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'title' => $this->title,
            'chapters' => ChaptersResource::collection($this->chapters),
        ];
    }
}
