<?php

namespace App\Modules\CMS\Http\Resources\API\V1;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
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
//            'thumbnail' => $this->resource->main_thumbnail,
            'thumbnail' => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::IMAGE, MediaTransformTypeEnum::IMAGE),
            'published_at' => $this->resource->published_at,
            // from meta
            'views' => $this->resource->views,
            // relations
            'mainCategory' => TermResource::make($this->resource->mainCategory)
        ];
    }

    public function with($request)
    {
        return [
            'success' => true
        ];
    }
}
