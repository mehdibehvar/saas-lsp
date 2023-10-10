<?php

namespace App\Modules\Calendar\Http\Resources\Api\V1;

use App\Core\Attribute\Http\Resources\Api\V1\ProductPropertyAttribute;
use App\Core\GalleryImage\Http\Resources\Api\V1\GalleryImageResource;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Resources\Json\JsonResource;

class OccasionResource extends JsonResource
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
            'title' => $this->title,
            'type'=> $this->type,
            'date'=> $this->date->format('Y/m/d'),
            'days_before_notification'=> $this->days_before_notification,
        ];
    }
}
