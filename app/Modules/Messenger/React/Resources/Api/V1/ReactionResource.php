<?php

namespace App\Modules\Messenger\React\Resources\Api\V1;

use App\Core\User\Http\Resources\Api\V1\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'created_at' => $this->created_at->timestamp,
            'react_by' => UserResource::make($this->whenLoaded('reactBy')),
        ];
    }
}
