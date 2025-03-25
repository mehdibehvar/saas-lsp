<?php

namespace App\Modules\Marketing\BannerPosition\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;
use App\Modules\Marketing\BannerPosition\Entities\BannerPosition;
use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;

class BannerPositionSlidesUpdateRequest extends BaseRequest
{
    public function rules()
    {
        $bannerPositionTable = (new BannerPosition())->getTable();

        return [
            'banner_position_id' => ['required', 'exists:'.$bannerPositionTable.',id'],
            'link' => ['nullable', 'url'],
            'title' => ['nullable', 'string'],
            'subtitle' => ['nullable', 'string'],
            'color' => ['nullable', 'string'],
            'bg_pattern' => ['nullable', 'string'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'display_time_counter_hours' => ['nullable', 'integer'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
