<?php

namespace App\Modules\Survey\Http\Resources\Front;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Resources\Json\JsonResource;

class SurveyResource extends JsonResource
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
            'slug' => $this->slug,
            'content' => $this->content,
            'type' => $this->type,
            'delay_show_candidate' => $this->delay_show_candidate,
            'candidates' => CandidateResource::collection($this->whenLoaded('candidates')),
            'items' => SurveyItemResource::collection($this->whenLoaded('itemsSortByOrd')),
        ];
    }
}
