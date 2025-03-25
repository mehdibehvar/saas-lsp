<?php

namespace App\Modules\Marketing\BannerPosition\Mappers;

use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use Illuminate\Http\Request;

class BannerSlideMapper
{
    public static function requestMap(
        Request $request,
        ?BannerPositionSlides $bannerSlide = null
    ): BannerPositionSlides
    {
        $bannerSlide = $bannerSlide ?? new BannerPositionSlides();

        $bannerSlide->link = $request->link;
        $bannerSlide->title = $request->title;
        $bannerSlide->subtitle = $request->subtitle;
        $bannerSlide->color = $request->color;
        $bannerSlide->bg_pattern = $request->bg_pattern;
        $bannerSlide->starts_at = $request->starts_at ?? now();
        $bannerSlide->ends_at = $request->ends_at;
        $bannerSlide->display_time_counter_hours = $request->display_time_counter_hours;
        $bannerSlide->is_active = $request->is_active ?? false;

        if (!$bannerSlide->sort_order) {
            $bannerSlide->sort_order = BannerPositionSlides::findLastSortPosition([
                "banner_position_id" => $request->banner_position_id,
                "is_active" => true,
            ]);
        }

        if (!$bannerSlide->banner_position_id) {
           $bannerSlide->banner_position_id = $request->banner_position_id;
        }

        return $bannerSlide;
    }
}