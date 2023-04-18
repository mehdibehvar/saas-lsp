<?php

namespace App\Modules\Messenger\Message\Http\Resources\Api\V1;

use App\Modules\Messenger\Conversation\Http\Resources\Api\V1\ConversationResource;
use App\Modules\Messenger\Message\Enums\MessageType;
use App\Modules\Messenger\React\Resources\Api\V1\ReactionResource;
use App\Core\User\Http\Resources\Api\V1\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class SearchMessageResource extends JsonResource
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
        ];
    }
}
