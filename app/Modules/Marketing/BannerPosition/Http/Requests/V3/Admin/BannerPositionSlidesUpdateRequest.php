<?php

namespace App\Modules\Marketing\BannerPosition\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class BannerPositionSlidesUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [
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
