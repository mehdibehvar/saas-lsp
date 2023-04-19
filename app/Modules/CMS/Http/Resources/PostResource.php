<?php

namespace App\Modules\CMS\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray($request)
    {
        return  [
            'id' => $this->resource->id,
            'title' => $this->resource->title,
            'slug' => $this->resource->slug,
            'type' => $this->resource->type,
            'content' => $this->resource->content,
        ];
    }
}
