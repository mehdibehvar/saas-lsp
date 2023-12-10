<?php

namespace App\Modules\Survey\Http\Resources\Front;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SurveyItemResource extends JsonResource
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
            'type' => $this->type,
            'validation_rules' => $this->validation_rules,
            'video' => $this->video,
            'score' => $this->score,
            'description' => $this->description,
            'payload' => $this->payload,
            'is_paid'=> $this->is_paid,
            'options' => SurveyOptionResource::collection($this->whenLoaded('options')),
        ];
    }
}
