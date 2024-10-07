<?php

namespace App\Core\User\Http\Resources;

use App\Core\Media\Enums\MediaCollectionEnum;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property \App\Core\User\Entities\Resume $resource */
class UserResumeCollection extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'user_id' => $this->resource->user_id,
            'type' => $this->resource->type,
            'level' => $this->resource->level,
            'target' => $this->resource->target,
            'status' => $this->resource->status,
//            'avatar_url' => $this->resource->avatar_url,
            'avatar' => $this->resource->avatar,
//            'banner_url' => $this->resource->banner_url,
            'banner' => $this->resource->banner,
            'full_name' => $this->resource->full_name,
            'position' => $this->resource->position,
            'description' => $this->resource->description,
            'short_description' => $this->resource->short_description,
            'experiences' => $this->resource->experiences,
            'languages' => $this->resource->languages,
            'education' => $this->resource->education,
            'skills' => $this->resource->skills,
            'courses' => $this->resource->courses,
            'certifications' => $this->resource->certifications,
            'portfolio' => $this->resource->portfolio,
            'contact_info' => $this->resource->contact_info,
            'social_info' => $this->resource->social_info,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
            'path' => $this->getResumePath(),
        ];
    }

    private function getResumePath(): string
    {
        return sprintf("%s/%s", $this->resource->type->value, $this->resource->user->slug);
    }
}
