<?php

namespace App\Modules\CMS\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return array_merge(
            $this->resource->toArray(),
            [
                'mainCategory' => $this->mainCategory,
                'readingTime' => $this->readingTime,
                'commentsCount' => $this->comments->count(),
                'comments' => $this->commentsWithChildren,
            ]
        );
    }
}
