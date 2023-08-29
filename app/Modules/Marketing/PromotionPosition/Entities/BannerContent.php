<?php

namespace App\Modules\Marketing\PromotionPosition\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Modules\Marketing\PromotionPosition\Enums\PromotionPositionBannerType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BannerContent extends Model
{
    use HasFactory, HasAttachment;

    protected $table = 'marketing_banner_contents';

    protected $guarded = [];


    public function position()
    {
        return $this->belongsTo(PromotionPosition::class, 'promotion_position_id');
    }




}
