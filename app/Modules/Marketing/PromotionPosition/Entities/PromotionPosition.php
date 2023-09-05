<?php

namespace App\Modules\Marketing\PromotionPosition\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Modules\Marketing\Banner\Database\factories\BannerFactory;
use App\Modules\Marketing\PromotionPosition\Enums\PromotionPositionBannerType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;


class PromotionPosition extends Model
{
    use HasFactory;

    protected $table = 'marketing_promotion_positions';

    protected $guarded = [];

    public function banners()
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
