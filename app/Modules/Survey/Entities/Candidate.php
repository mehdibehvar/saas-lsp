<?php

namespace App\Modules\Survey\Entities;

use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Modules\HLMS\Entities\Course as HlmsProduct;
use App\Modules\LMS\Product\Entities\Product as LmsProduct;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Models\BaseModel;
use App\Core\General\Utilities\DateTime;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\MediaLibrary\HasMedia;

class Candidate extends BaseModel implements HasMedia
{
    use InteractsWithCoreMedia;

    protected $table = "survey_candidates";
    protected $guarded = ['id'];
    protected $casts = [
        'custom_voices' => 'array',
    ];

    public function entity(): MorphTo
    {
        return $this->morphTo();
    }

    public function getCreatedAtInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
    }

    public function surveys(): BelongsToMany
    {
        return $this->belongsToMany(Survey::class, 'survey_candidate', 'candidate_id', 'survey_id');
    }

    public function shopProducts(): MorphMany
    {
        return $this->morphMany(ShopProduct::class, 'entity');
    }

    public function lmsProducts(): MorphMany
    {
        return $this->morphMany(LmsProduct::class, 'entity');
    }

    public function hlmsCourses(): MorphMany
    {
        return $this->morphMany(HlmsProduct::class, 'entity');
    }
}
