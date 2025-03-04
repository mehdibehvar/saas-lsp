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

namespace App\Modules\Marketing\BannerPosition\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Marketing\BannerPosition\Rules\UniqueBannerSlideOrderRule;

class CreateOrUpdateBannerPositionSlidesValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'banner_position_id'         => ['required','exists:marketing_banner_positions,id'],
            'banner_position_slide_id'   => ['nullable','exists:marketing_banner_position_slides,id'],
            'link'                       => ['nullable','url'],
            'title'                      => ['nullable','string'],
            'subtitle'                   => ['nullable','string'],
            'color'                      => ['nullable','string'],
            'bg_pattern'                 => ['nullable','string'],
            'starts_at'                  => ['nullable','date'],
            'ends_at'                    => ['nullable','date'],
            'display_time_counter_hours' => ['nullable','integer'],
            'sort_order'                 => [
                'required',
                'integer',
                new UniqueBannerSlideOrderRule(
                    banner_position_id: $this->requestData['banner_position_id'],
                    slide_id: $this->requestData['banner_position_slide_id'] ?? null,
                )],
            'is_active'                  => ['required','boolean'],
            'unique_id'                  => ['string','size:32'],
        ];
    }

    public function prepareForValidation(): void
    {
        $this->requestData['is_active'] = $this->requestData['is_active'] ?? 0;
    }
}
