<?php

namespace App\Modules\LMS\Enrollment\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ChapterEnrollmentResourceCollection extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->entity->id,
            'root_item' => $this->entity->root_item,
            'parent_id' => $this->entity->parent_id,
            'product_id' => $this->entity->product_id,
            'type' => $this->entity->type,
            'title' => $this->entity->title,
            'description' => $this->entity->description,
            'is_demo' => $this->entity->is_demo,
            'is_wrapper' => $this->entity->is_wrapper,
            'payload' => $this->entity->payload,
            'order' => $this->entity->order,
            'creator_id' => $this->entity->creator_id,
            'publish'=> [
                'status' => !is_null($this->entity->published_at),
                'date' => $this->entity->published_at,
                'date_fa' => verta($this->entity->published_at)->format('Y-m-d'),
            ],
            'scheduled_for' => $this->entity->scheduled_for,
            'deleted_at' => $this->entity->deleted_at,
            'created_at' => $this->entity->created_at,
            'updated_at' => $this->entity->updated_at,
            'product' => $this->entity->product,
            'first_item' => $this->first_item,
        ];
    }
}
