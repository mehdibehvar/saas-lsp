<?php

namespace App\Modules\Marketing\PromotionPosition\Entities;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Traits\HasAttachment;
use App\Core\General\Utilities\DateTime;
use App\Core\General\Utilities\Lang;
use App\Modules\Marketing\PromotionPosition\Enums\PromotionPositionBannerType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BannerContent extends Model
{
    use HasFactory, HasAttachment;

    protected $table = 'marketing_banner_contents';

    protected $guarded = [];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at' => 'date'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePresentable($query)
    {
        return $query->where('starts_at', '<=', now())->where('ends_at', '>=', now());
    }

    public function getStartsAtFaAttribute(): string
    {
        $date = verta($this->attributes['starts_at']);
        $day = Lang::toPersian($date->format('%d'));
        $month = Lang::toPersian($date->format('%B'));
        return sprintf("%s %s", $day, $month);
    }

    public function getEndsAtFaAttribute(): string
    {
        $date = verta($this->attributes['ends_at']);
        $day = Lang::toPersian($date->format('%d'));
        $month = Lang::toPersian($date->format('%B'));
        return sprintf("%s %s", $day, $month);
    }

    public function position()
    {
        return $this->belongsTo(PromotionPosition::class, 'promotion_position_id');
    }

    public function desktopImage()
    {
        return $this->belongsTo(Attachment::class, 'desktop_image_id');
    }

    public function mobileImage()
    {
        return $this->belongsTo(Attachment::class, 'mobile_image_id');
    }


}
