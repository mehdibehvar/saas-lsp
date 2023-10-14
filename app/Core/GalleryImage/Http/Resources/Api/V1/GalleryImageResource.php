<?php

namespace App\Core\GalleryImage\Http\Resources\Api\V1;

use App\Core\User\Facades\UserService;
use Illuminate\Http\Resources\Json\JsonResource;

class GalleryImageResource extends JsonResource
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
            'attachment_id'=> $this->attachment_id,
            'attachment'=> $this->attachment,
            'sort_order'=> $this->sort_order,
            'is_main'=> $this->is_main,
        ];
    }
}
