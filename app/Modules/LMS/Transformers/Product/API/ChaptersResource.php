<?php

namespace Modules\LMS\Transformers\Product\API;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ChaptersResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
//        dd($this);
        return [
            'title' => $this->title,
            'type' => $this->type,
            'description' => $this->description,
            'is_demo' => $this->is_demo,
            'is_wrapper' => $this->is_wrapper,
            'payload' => $this->payload,
            'order' => $this->order,
            'published_at' => $this->published_at,
            'scheduled_for' => $this->scheduled_for,
            'items' => ProductItemsResource::collection($this->items()->get()),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
