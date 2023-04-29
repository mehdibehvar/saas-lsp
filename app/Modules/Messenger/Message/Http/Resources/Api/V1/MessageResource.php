<?php

namespace App\Modules\Messenger\Message\Http\Resources\Api\V1;

use App\Modules\Messenger\Conversation\Http\Resources\Api\V1\ConversationResource;
use App\Modules\Messenger\Message\Enums\MessageType;
use App\Modules\Messenger\React\Resources\Api\V1\ReactionResource;
use App\Core\User\Http\Resources\Api\V1\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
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
            'type' => [
                'key' => $this->type,
                'value' => MessageType::tryFrom((int)$this->type)->name,
            ],
            'content' => $this->content,
            'caption' => $this->caption,
            'meta' => $this->meta,
            //'is_read' => $this->is_read,
            'parent' => self::make($this->whenLoaded('parent')),
            'parent_id' => $this->parent_id,
            'forwarded' => self::make($this->whenLoaded('forwarded')),
            'question_id' => $this->question_id,
            //'reply_count' => $this->reply_count,
            'created_at' => $this->created_at->timestamp,
            'sender' => UserResource::make($this->whenLoaded('sender')),
            'conversation' => ConversationResource::make($this->whenLoaded('conversation')),
            'reactions' => ReactionResource::collection($this->whenLoaded('reactions')),
            //todo: fix pivot that
            'read_by' => $this->whenLoaded('conversation', $this->readBy()),
        ];
    }
}
