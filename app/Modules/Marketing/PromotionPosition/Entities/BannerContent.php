<?php

namespace App\Modules\Marketing\PromotionPosition\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\General\Utilities\Lang;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BannerContent extends BaseModel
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

    public function position(): BelongsTo
    {
        return $this->belongsTo(PromotionPosition::class, 'promotion_position_id');
    }

    public function getDesktopImageAttribute(): array
    {
        return transform_image($this, MediaCollectionEnum::DESKTOP_IMAGE);
    }

    public function getMobileImageAttribute(): array
    {
        return transform_image($this, MediaCollectionEnum::MOBILE_IMAGE);
    }
}
