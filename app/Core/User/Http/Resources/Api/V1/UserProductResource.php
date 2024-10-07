<?php

namespace App\Core\User\Http\Resources\Api\V1;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserProductResource extends JsonResource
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
            'type' => $this->type,
            'supertype' => $this->supertype,
            'age_range' => $this->age_range,
            'support_type' => $this->support_type,
            'slug' => $this->slug,
            'title' => $this->title,
            'stream_service' => $this->stream_service,
            'stream_id' => $this->stream_id,
            'starts_at' => $this->starts_at,
            'category_id' => $this->category_id,
            'pre_reqs' => $this->pre_reqs,
            'tags' => $this->tags,
            'gift_products' => $this->gift_products,
            'estimated_time' => $this->estimated_time,
            'price' => $this->price,
            'max_discount_percent' => $this->max_discount_percent,
            'status' => $this->status,
            'is_on_sale' => $this->is_on_sale,
            'interviewer_ids' => $this->interviewer_ids,
            'persona_ids' => $this->persona_ids,
            'period_months' => $this->period_months,
            'free_access' => $this->free_access,
            'required_interview' => $this->required_interview,
            'is_downloadable' => $this->is_downloadable,
            'sale_days' => $this->sale_days,
            'cycle_days' => $this->cycle_days,
            'color' => $this->color,
            'icon_single_color' => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::ICON, MediaTransformTypeEnum::IMAGE),
            'icon_multi_color' => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::ICON_MULTIPLE_COLOR, MediaTransformTypeEnum::IMAGE),
            'creator_id' => $this->creator_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'items_count' => $this->published_items_count_without_chapters_and_headings,
        ];
    }
}
