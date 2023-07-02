<?php

namespace App\Modules\Survey\Entities;

use App\Modules\HLMS\Entities\Course as HlmsProduct;
use App\Modules\LMS\Product\Entities\Product as LmsProduct;
use App\Modules\Shop\Entities\Product as ShopProduct;
use Illuminate\Database\Eloquent\Model;
use App\Core\General\Utilities\DateTime;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

class Candidate extends Model
{
    use EntityHasMetadataTrait;

    protected $table = "survey_candidates";
    protected $guarded = ['id'];
    protected $casts = [
        'custom_voices' => 'array',
    ];

    public function entity()
    {
        return $this->morphTo();
    }

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Candidate', 'کاندیدا');
    }

    public function getCreatedAtInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
    }

    public function surveys()
    {
        return $this->belongsToMany(Survey::class, 'survey_candidate', 'candidate_id', 'survey_id');
    }

    public function shopProducts()
    {
        return $this->morphMany(ShopProduct::class, 'entity');
    }

    public function lmsProducts()
    {
        return $this->morphMany(LmsProduct::class, 'entity');
    }

    public function hlmsCourses()
    {
        return $this->morphMany(HlmsProduct::class, 'entity');
    }
}
