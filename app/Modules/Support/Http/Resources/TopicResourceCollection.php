<?php

namespace App\Modules\Support\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TopicResourceCollection extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        $topic = $this->resource->toArray();
        $data = [
            'id' => $this->id,
            'creator_id' => $this->creator_id,
            'community_id' => $this->community_id,
            'section' => $this->section,
            'hide_in_community' => $this->hide_in_community,
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'entity_type' => $this->entity_type,
            'entity_id' => $this->entity_id,
            'status' => $this->status,
            'second' => $this->second,
            'views' => $this->views,
            'likes' => $this->likes,
            'likes_log' => $this->likes_log,
            'reply_count' => $this->reply_count,
            'is_anonymous' => $this->is_anonymous,
            'closed_at' => $this->closed_at,
            'closed_by' => $this->closed_by,
            'resolved_at' => $this->resolved_at,
            'resolved_by' => $this->resolved_by,
            'first_replied_at' => $this->first_replied_at,
            'first_replied_by' => $this->first_replied_by,
            'last_replied_at' => $this->last_replied_at,
            'last_replied_by' => $this->last_replied_by,
            'uri' => $this->uri,
            'creator_last_seen_at' => $this->creator_last_seen_at,
            'deleted_by' => $this->deleted_by,
            'deleted_at' => $this->deleted_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];

        if (isset($topic['replies'])) {
            $data['replies'] = ReplyResourceCollection::collection($this->replies);
        }

        if (isset($topic['creator'])) {
            $data['creator'] = $topic['creator'];
        }

        if (isset($topic['community'])) {
            $data['community'] = $topic['community'];
        }

        if (isset($topic['entity'])) {
            $data['entity'] = $topic['entity'];
        }

        if (isset($topic['last_replier'])) {
            $data['last_replier'] = $topic['last_replier'];
        }

        if (isset($topic['resolver'])) {
            $data['resolver'] = $topic['resolver'];
        }

        if (isset($topic['attachments'])) {
            $data['attachments'] = $topic['attachments'];
        }

        return $data;
    }
}
