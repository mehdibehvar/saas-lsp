<?php

namespace App\Modules\Support\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class TopicListCollection extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
        ];
    }
}
