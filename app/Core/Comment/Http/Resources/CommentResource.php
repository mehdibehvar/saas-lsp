<?php

namespace App\Core\Comment\Http\Resources;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return array_merge(parent::toArray($request), [
            'rate' => [
                'show' => true,
                'value' => $this->meta['rate'] ?? null,
            ],
//            'avatar_url' => $this->userAvatarUrl(),
            'avatar' => $this->user ? MediaTransformUtility::handle($this->user, MediaCollectionEnum::AVATAR, MediaTransformTypeEnum::IMAGE) : [],
            'from_support' => $this->fromSupport(),
            'children' => CommentResource::collection($this->children),
            'created_at_in_persian' => $this->createdAtInPersian,
        ]);
    }

    private function fromSupport(): bool
    {
        return !is_null($this?->user?->employee);
    }
}
