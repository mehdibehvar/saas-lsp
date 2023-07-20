<?php

namespace App\Modules\Survey\Http\Resources\Front;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Resources\Json\JsonResource;

class SurveyAnswersheetResource extends JsonResource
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
            'answers'=> $this->answers,
            'current_page'=> $this->current_page,
        ];
    }
}
