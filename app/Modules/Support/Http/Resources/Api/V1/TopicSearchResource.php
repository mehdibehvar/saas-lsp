<?php

namespace App\Modules\Support\Http\Resources\Api\V1;

use App\Core\User\Http\Resources\Api\V1\MinimumUserResource;
use App\Modules\Support\Entities\Topic;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Topic $resource
 */
class TopicSearchResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'title' => $this->resource->title,
            'uri' => $this->resource->uri,
            'reply_count' => $this->resource->reply_count,
            'resolved_by' => $this->resource->resolved_by,
            'last_replied_by' => $this->resource->last_replied_by,
            'created_at' => $this->resource->created_at,
            'resolved_at' => $this->resource->resolved_at,
            'last_replied_at' => $this->resource->last_replied_at,
            'creator' => MinimumUserResource::make($this->resource->creator),
            'resolver' => MinimumUserResource::make($this->resource->resolver),
            'last_replier' => MinimumUserResource::make($this->resource->last_replier),
            'community' => CommunityResource::make($this->resource->community),
        ];
    }

    public function with($request)
    {
        return [
            'success' => true
        ];
    }
}
