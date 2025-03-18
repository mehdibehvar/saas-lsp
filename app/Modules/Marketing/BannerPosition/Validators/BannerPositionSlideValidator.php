<?php

declare(strict_types=1);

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

namespace App\Modules\Marketing\BannerPosition\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Marketing\BannerPosition\Entities\BannerPosition;
use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;

class BannerPositionSlideValidator extends EntityValidator
{
    public function rules(): array
    {
        $bannerPositionTable = (new BannerPosition())->getTable();
        $bannerPositionSlidesTable = (new BannerPositionSlides())->getTable();

        return [
            'banner_position_id' => ['required', 'exists:'.$bannerPositionTable.',id'],
            'banner_position_slide_id' => ['nullable', 'exists:'.$bannerPositionSlidesTable.',id'],
            'link' => ['nullable', 'url'],
            'title' => ['nullable', 'string'],
            'subtitle' => ['nullable', 'string'],
            'color' => ['nullable', 'string'],
            'bg_pattern' => ['nullable', 'string'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'display_time_counter_hours' => ['nullable', 'integer'],
            'is_active' => ['required', 'boolean'],
            'unique_id' => ['string', 'size:32'],
        ];
    }

    public function prepareForValidation(): void
    {
        $this->requestData['is_active'] = $this->requestData['is_active'] ?? 0;
        $this->requestData['starts_at'] = $this->requestData['starts_at'] ?? now();
    }
}
