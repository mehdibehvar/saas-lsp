<?php

namespace App\Modules\LMS\Shared\Transformers\Product\API;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HeadingResource extends JsonResource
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
            'title' => $this->title,
            'chapters' => ChaptersResource::collection($this->chapters),
        ];
    }
}
