<?php

namespace App\Modules\Marketing\PromotionPosition\Entities;

use App\Modules\Marketing\PromotionPosition\Enums\PromotionPositionBannerType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;


class PromotionPosition extends Model
{
    use HasFactory;

    protected $table = 'marketing_promotion_positions';

    protected $guarded = [];

    public function banners(): HasMany
    {
        return $this->hasMany(BannerContent::class);
    }

    public function getIsImageTypeAttribute()
    {
        return $this->attributes['banner_type'] == PromotionPositionBannerType::Image->value;
    }

    public function getIsHtmlTypeAttribute()
    {
        return $this->attributes['banner_type'] == PromotionPositionBannerType::Html->value;
    }

}
