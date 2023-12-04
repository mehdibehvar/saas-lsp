<?php

namespace App\Modules\Marketing\PromotionPosition\Validators;

use App\Core\General\Contracts\EntityValidator;

class CreateOrUpdateBannerContentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'promotion_position_id' => 'required|exists:marketing_promotion_positions,id',
            'desktop_image_url' => 'nullable|url',
            'mobile_image_url' => 'nullable|url',
            'link' => 'nullable|url',
            'title' => 'nullable|string',
            'subtitle' => 'nullable|string',
            'color' => 'nullable|string',
            'bg_pattern' => 'nullable|string',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
            'display_time_counter_hours' => 'nullable|integer',
            'sort_order' => 'required|integer',
            'is_active' => 'required|boolean',
        ];
    }
}
