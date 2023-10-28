<?php

namespace App\Core\Attachment\Http\Resources\API\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class AttachmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'url'=> $this->url,
            'size'=> $this->size,
            'duration'=> $this->duration
        ];
    }
}
