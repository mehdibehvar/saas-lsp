<?php

namespace App\Modules\LMS\Product\Http\Resources;

use App\Core\User\Http\Resources\UserResourceCollection;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\SalesFlow\Cart\Utilities\CouponUtility;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read Product $resource
 */
class ProductsResource extends JsonResource
{
    public function toArray($request)
    {
        // TODO: refactor and moved campaign data
        $campaignData = [];
        $finalPrice = $this->resource->price;
        if ($request->routeIs('api.lms.product.find')) {
            $campaignData = Campaign::getPrimaryCampaign(
                $this->resource->getTable(),
                $this->resource->id
            );
            if (!empty($campaignData)) {
                $finalPrice = CouponUtility::applyOnPrice(
                    $this->resource->price,
                    $campaignData['coupon_type'],
                    $campaignData['coupon_value'],
                );
            }
        }

        return [
            'id' => $this->id,
            'type' => $this->type,
            'type_in_english' => strtolower($this->type->name),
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
            'teachers' => $this->teachers,
            'mentors' => $this->mentors,
            'estimated_time' => $this->estimated_time,
            'faculty' => $this->faculty,
            'price' => $this->price,
            'final_price' => $finalPrice,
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
            'category' => $this->category,
            'terms' => $this->terms,
            'screen_url' => $this->screen_url,
            'chapters_url' => $this->chapters_url,
            'color' => $this->color,
            'icon_multi_color' => $this->icon_multi_color,
            'icon_single_color' => $this->icon_single_color,
            'main_teacher' => !is_null($this->main_teacher) ? (new UserResourceCollection($this->main_teacher)) : [],
            'videos_feedbacks_emojis' => config('product.videos_feedbacks_emojis'),
            'campaign_data' => $campaignData,
        ];
    }

}
