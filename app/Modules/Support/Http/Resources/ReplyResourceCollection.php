<?php

namespace App\Modules\Support\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReplyResourceCollection extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        $reply = $this->resource->toArray();
        $data = [
            'id' => $this->id,
            'replier_id' => $this->replier_id,
            'topic_id' => $this->topic_id,
            'content' => $this->content,
            'is_verified' => $this->is_verified,
            'likes' => $this->likes,
            'likes_log' => $this->likes_log,
            'from_support' => $this->from_support,
            'replied_at' => $this->replied_at,
            'deleted_at' => $this->deleted_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];

        if (isset($reply['replier'])) {
            $data['replier'] = $this->replier;
        }

        return $data;
    }
}
