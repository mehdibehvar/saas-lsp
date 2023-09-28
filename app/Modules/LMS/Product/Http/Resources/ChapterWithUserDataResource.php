<?php

namespace App\Modules\LMS\Product\Http\Resources;

use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Http\Resources\Json\JsonResource;

class ChapterWithUserDataResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'root_item' => $this->root_item,
            'parent_id' => $this->parent_id,
            'product_id' => $this->product_id,
            'type' => $this->type,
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
            'first_item' => $this->first_item,
            'items' => ProductItemWithoutAttachmentsResourceCollection::collection($this->publishedItems)
        ];
    }
}
