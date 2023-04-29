<?php

namespace App\Core\User\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->display_name,
            'profile' => $this->profile,
            'last_active_at' => $this->last_active_at?->timestamp,
            'created_at' => $this->created_at->timestamp,
        ];
    }
}
