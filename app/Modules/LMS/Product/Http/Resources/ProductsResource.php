<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\LMS\Product\Http\Resources;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\User\Http\Resources\UserResourceCollection;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Marketing\Campaign\Services\CampaignService;
use App\Modules\SalesFlow\Cart\Utilities\CouponUtility;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Product $resource
 */
class ProductsResource extends JsonResource
{
    public function toArray($request)
    {
        // TODO: refactor and moved campaign data
        $finalPrice = $this->resource->price;
        $campaign   = CampaignService::lazyLoadCampaign(
            new Collection([$this->resource])
        );
        $campaignData = $campaign->first()?->primaryCampaign ?? [];
        if (!empty($campaignData)) {
            $finalPrice = CouponUtility::applyOnPrice(
                $this->resource->price,
                $campaignData['coupon_type'],
                $campaignData['coupon_value'],
            );
        }

        $meta = $this->meta;

        unset($meta['media_id']);

        return [
            'id'                   => $this->id,
            'type'                 => $this->type,
            'type_in_english'      => strtolower($this->type->name),
            'type_in_persian'      => $this->type?->toPersian(),
            'supertype'            => $this->supertype,
            'age_range'            => $this->age_range,
            'support_type'         => $this->support_type,
            'slug'                 => $this->slug,
            'title'                => $this->title,
            'description'          => do_shortcode($this->description),
            'stream_service'       => $this->stream_service,
            'stream_id'            => $this->stream_id,
            'starts_at'            => $this->starts_at,
            'category_id'          => $this->category_id,
            'pre_reqs'             => $this->pre_reqs,
            'tags'                 => $this->tags,
            'gift_products'        => $this->gift_products,
            'estimated_time'       => $this->estimated_time,
            'price'                => $this->price,
            'final_price'          => $finalPrice,
            'max_discount_percent' => $this->max_discount_percent,
            'status'               => $this->status,
            'is_on_sale'           => $this->is_on_sale,
            'dont_list'            => $this->dont_list,
            'interviewer_ids'      => $this->interviewer_ids,
            'persona_ids'          => $this->persona_ids,
            'free_access'          => $this->free_access,
            'required_interview'   => $this->required_interview,
            'required_adviser'     => $this->required_adviser,
            'use_streaming'        => $this->use_streaming,
            'sale_days'            => $this->sale_days,
            'cycle_days'           => $this->cycle_days,
            'meta'                 => $meta,
            'seo'                  => $this->seo,
            'community_id'         => $this->community_id,
            'creator_id'           => $this->creator_id,
            'created_at'           => $this->created_at,
            'updated_at'           => $this->updated_at,
            'total_duration'       => $this->total_attachments_durations,
            'overall_review'       => $this->overall_review,
            'enrollments_count'    => $this->enrollments_count,
            // 'persona' => $this->personas_detail,
            'items_count'             => $this->published_items_count_without_chapters_and_headings,
            'category'                => $this->category,
            'terms'                   => $this->terms,
            'color'                   => $this->color,
            'icon_multi_color'        => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::ICON_MULTIPLE_COLOR, MediaTransformTypeEnum::IMAGE),
            'icon_single_color'       => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::ICON, MediaTransformTypeEnum::IMAGE),
            'main_teacher'            => null !== $this->main_teacher ? (new UserResourceCollection($this->main_teacher)) : [],
            'videos_feedbacks_emojis' => $this->handleEmojisMedia(),
            'campaign_data'           => $campaignData,
            'custom_landing'          => $this->custom_landing,
            'intro_video'             => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::VIDEO, MediaTransformTypeEnum::VIDEO),
            'banner'                  => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::BANNER, MediaTransformTypeEnum::IMAGE),
            'catalogue'               => MediaTransformUtility::handle($this->resource, MediaCollectionEnum::DOCUMENT),
        ];
    }

    private function handleEmojisMedia(): array
    {
        $emojis = config('product.videos_feedbacks_emojis');
        foreach ($emojis as $emoji) {
            $emoji['icon_url'] = $emoji['icon_url']->getViteUrl();
        }

        return $emojis;
    }
}
