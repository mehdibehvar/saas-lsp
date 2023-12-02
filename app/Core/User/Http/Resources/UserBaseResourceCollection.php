<?php

namespace App\Core\User\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserBaseResourceCollection extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        $user = $this->resource->toArray();

        $user['full_name'] = $this->full_name;

        return $user;
    }
}
