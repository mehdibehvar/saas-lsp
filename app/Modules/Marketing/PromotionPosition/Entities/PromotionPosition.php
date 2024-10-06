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

namespace App\Modules\Marketing\PromotionPosition\Entities;

use App\Models\BaseModel;
use App\Modules\Marketing\PromotionPosition\Enums\PromotionPositionBannerType;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromotionPosition extends BaseModel
{
    protected $table = 'marketing_promotion_positions';

    protected $guarded = [];

    public function banners(): HasMany
    {
        return $this->hasMany(BannerContent::class);
    }

    public function getIsImageTypeAttribute(): bool
    {
        return $this->attributes['banner_type'] === PromotionPositionBannerType::Image->value;
    }

    public function getIsHtmlTypeAttribute(): bool
    {
        return $this->attributes['banner_type'] === PromotionPositionBannerType::Html->value;
    }
}
