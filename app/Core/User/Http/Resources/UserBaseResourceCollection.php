<?php

namespace App\Core\User\Http\Resources;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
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
        $user['avatar'] = MediaTransformUtility::handle($this->resource, MediaCollectionEnum::AVATAR, MediaTransformTypeEnum::IMAGE);

        return $user;
    }
}
