<?php

namespace App\Core\User\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResumeCollection extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'type' => $this->type,
            'level' => $this->level,
            'target' => $this->target,
            'status' => $this->status,
            'avatar_url' => $this->avatar_url,
            'banner_url' => $this->banner_url,
            'full_name' => $this->full_name,
            'position' => $this->position,
            'description' => $this->description,
            'experiences' => $this->experiences,
            'languages' => $this->languages,
            'education' => $this->education,
            'skills' => $this->skills,
            'courses' => $this->courses,
            'certifications' => $this->certifications,
            'portfolio' => $this->portfolio,
            'contact_info' => $this->contact_info,
            'social_info' => $this->social_info,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'path' => $this->getResumePath(),
        ];
    }

    private function getResumePath(): string
    {
        return sprintf("%s/%s", $this->type->value, $this->user->slug);
    }
}
