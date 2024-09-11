<?php

namespace App\Core\User\Http\Resources;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Http\Transformers\V3\Client\ImageTransformer;
use Illuminate\Http\Resources\Json\JsonResource;

class UserBaseResourceCollection extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        $user = $this->resource->toArray();

        $user['full_name'] = $this->full_name;
        $user['avatar'] = transform_image($this->resource, MediaCollectionEnum::AVATAR);

        return $user;
    }
}
