<?php

namespace App\Modules\Marketing\PromotionPosition\Entities;

use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Modules\Marketing\PromotionPosition\Enums\PromotionPositionBannerType;
use App\Models\BaseModel;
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
        return $this->attributes['banner_type'] == PromotionPositionBannerType::Image->value;
    }

    public function getIsHtmlTypeAttribute(): bool
    {
        return $this->attributes['banner_type'] == PromotionPositionBannerType::Html->value;
    }
}
