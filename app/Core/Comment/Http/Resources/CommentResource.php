<?php

namespace App\Core\Comment\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return array_merge(parent::toArray($request), [
            'rate' => [
                'show' => true,
                'value' => $this->meta['rate'] ?? null,
            ],
            'avatar_url' => $this->userAvatarUrl(),
            'from_support' => $this->fromSupport(),
            'children' => CommentResource::collection($this->children),
            'created_at_in_persian' => $this->createdAtInPersian,
        ]);
    }

    private function fromSupport(): bool
    {
        return !is_null($this?->user?->employee);
    }

    private function userAvatarUrl()
    {
        return (!is_null($this->user) && !is_null($this->user->avatar_url))
            ? $this->user->avatar_url
            : asset('img/gravatar.jpeg');
    }
}
