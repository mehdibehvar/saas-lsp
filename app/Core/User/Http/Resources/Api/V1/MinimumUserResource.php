<?php

namespace App\Core\User\Http\Resources\Api\V1;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\User\Entities\User;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property User $resource
 */
class MinimumUserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
//            'avatar_url' => $this->resource->avatar_url,
            'avatar' => transform_image($this->resource, MediaCollectionEnum::AVATAR),
            'display_name' => $this->resource->display_name,
            'real_name' => $this->resource->real_name,
            'full_name' => $this->resource->full_name,
        ];
    }
}
