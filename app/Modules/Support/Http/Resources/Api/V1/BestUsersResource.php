<?php

namespace App\Modules\Support\Http\Resources\Api\V1;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\User\Entities\User;
use Illuminate\Http\Resources\Json\JsonResource;

class BestUsersResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'user_id' => $this->user_id,
            'is_verified' => $this->is_verified,
            'likes' => $this->likes,
//            'avatar_url' => User::find($this->user_id)->avatar_url,
            'avatar' => MediaTransformUtility::handle(User::find($this->user_id), MediaCollectionEnum::AVATAR, MediaTransformTypeEnum::IMAGE),
            'real_name' => $this->real_name,
            'display_name' => $this->display_name,
            'support_replier_count' => $this->support_replier_count,
        ];
    }
}
