<?php

namespace App\Modules\Messenger\Conversation\Http\Resources\Api\V1;

use App\Modules\Messenger\Conversation\Enums\ConversationType;
use App\Modules\Messenger\Message\Http\Resources\Api\V1\MessageResource;
use App\Core\User\Http\Resources\Api\V1\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'image' => $this->image,
            'product_id' => $this->product_id,
            'type' => [
                'key' => $this->type,
                'value' => ConversationType::tryFrom((int)$this->type)->name,
            ],
            'permissions' => $this->pivot->permissions ?? [],
            'is_admin' => $this->pivot->is_admin ?? null,
            'creator' => UserResource::make($this->whenLoaded('creator')),
            'last_message' => MessageResource::make($this->whenLoaded('lastMessage')),
            'unread_messages' => $this->whenCounted('unreadMessages'),
            'active_users' => $this->whenCounted('activeUsers'),
            'expired_at' => $this->expired_at?->timestamp,
            'created_at' => $this->created_at->timestamp,
        ];
    }
}
