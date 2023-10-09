<?php

namespace App\Modules\CMS\Http\Resources\API\V1;

use App\Core\Term\Http\Resources\API\V1\TermResource;
use App\Modules\CMS\Entities\Post;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Post $resource
 */
class PostSearchResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'title' => $this->resource->title,
            'slug' => $this->resource->slug,
            'thumbnail' => $this->resource->thumbnail,
            'published_at' => $this->resource->published_at,
            // from meta
            'views' => $this->resource->views,
            // relations
            'mainCategory' => TermResource::make($this->resource->mainCategories()->first())
        ];
    }

    public function with($request)
    {
        return [
            'success' => true
        ];
    }
}
