<?php

namespace App\Modules\LMS\Product\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ChapterResourceCollection extends JsonResource
{
    public function __construct($resource, private bool $withChildren = true)
    {
        parent::__construct($resource);
    }

    public function toArray($request)
    {
        $data = [
            'id' => $this->id,
            'root_item' => $this->root_item,
            'parent_id' => $this->parent_id,
            'product_id' => $this->product_id,
            'type' => $this->type,
            'type_en' => strtolower($this->type->name),
            'title' => $this->title,
            'description' => $this->description,
            'is_demo' => $this->is_demo,
            'is_wrapper' => $this->is_wrapper,
            'payload' => $this->payload,
            'order' => $this->order,
            'creator_id' => $this->creator_id,
            'published_at' => $this->published_at,
            'scheduled_for' => $this->scheduled_for,
            'deleted_at' => $this->deleted_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'is_published' => $this->is_published,
            'items_count' => $this->published_children_count,
            'attachment_duration_sum' => $this->attachment_duration_sum,
            'progress_percent' => $this->progress_percent,
            'completed_items' => $this->completed_items,
            'locked' => $this->locked,
        ];
        if ($this->first_item) {
            $data['first_item'] = (new ProductItemResourceCollection($this->first_item))->toArray($request);
        }

        if (isset($this->resource->toArray()['published_children'])) {
            $data['items'] = ProductItemResourceCollection::collection($this->publishedChildren);
        }

        return $data;
    }
}
