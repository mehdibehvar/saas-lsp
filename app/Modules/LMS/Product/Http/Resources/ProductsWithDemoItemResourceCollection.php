<?php

namespace App\Modules\LMS\Product\Http\Resources;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductsWithDemoItemResourceCollection extends JsonResource
{
    public function toArray($request)
    {
        $product = $this->resource->toArray();
        return [
            'id' => $this->id,
            'type' => $this->type,
            'type_in_persian' => $this->type?->toPersian(),
            'supertype' => $this->supertype,
            'age_range' => $this->age_range,
            'support_type' => $this->support_type,
            'slug' => $this->slug,
            'title' => $this->title,
            'description' => do_shortcode($this->description),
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
            'free_access' => $this->free_access,
            'required_interview' => $this->required_interview,
            'use_streaming' => $this->use_streaming,
            'sale_days' => $this->sale_days,
            'cycle_days' => $this->cycle_days,
            'meta' => $this->meta,
            'seo' => $this->seo,
            'community_id' => $this->community_id,
            'creator_id' => $this->creator_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'total_duration' => $this->total_attachments_durations,
            'overall_review' => $this->overall_review,
            'enrollments_count' => $this->enrollments_count,
            'persona' => $this->personas_detail,
            'items_count' => $this->published_items_count_without_chapters_and_headings,
            'category' => $this?->category,
            'terms' => $this->terms,
            'color' => $this->color ,
            'icon_multi_color'        => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::ICON_MULTIPLE_COLOR, MediaTransformTypeEnum::IMAGE),
            'icon_single_color'       => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::ICON, MediaTransformTypeEnum::IMAGE),
//            'icon_multi_color'        => $this->icon_multi_color,
//            'icon_single_color'       => $this->icon_single_color,
            'published_demo_items' => ProductItemResourceCollection::collection($this->publishedDemoItems),
            'community' => $product['community'] ?? null,
//            'banner_url' => $this->banner_url,
            'intro_video' => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::VIDEO, MediaTransformTypeEnum::VIDEO),
            'banner' => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::BANNER, MediaTransformTypeEnum::IMAGE),
            'catalogue' => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::DOCUMENT),
        ];
    }
}
