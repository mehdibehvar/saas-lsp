<?php

namespace App\Modules\Calendar\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OccasionResource extends JsonResource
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
            'title' => $this->title,
            'type'=> $this->type,
            'date'=> $this->date->format('Y/m/d'),
            'days_before_notification'=> $this->days_before_notification,
        ];
    }
}
