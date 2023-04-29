<?php

namespace App\Modules\Messenger\Conversation\Http\Resources\Api\Microservice;

use App\Modules\Messenger\Conversation\Enums\ConversationType;
use App\Modules\User\Resources\Api\Microservice\UserResource;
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
            'creator' => UserResource::make($this->whenLoaded('creator')),
            'expired_at' => $this->expired_at?->timestamp,
            'created_at' => $this->created_at->timestamp,
        ];
    }
}
