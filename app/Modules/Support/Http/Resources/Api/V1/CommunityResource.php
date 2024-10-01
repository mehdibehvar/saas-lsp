<?php

namespace App\Modules\Support\Http\Resources\Api\V1;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Modules\Support\Entities\Community;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Community $resource
 */
class CommunityResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'slug' => $this->resource->slug,
            'name_en' => $this->resource->name_en,
            'name_fa' => $this->resource->name_fa,
//            'icon_image' => $this->resource->icon_image,
            'icon' => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::ICON, MediaTransformTypeEnum::IMAGE),
            'description' => $this->resource->description,
            'parent_id' => $this->resource->parent_id,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }
}
