<?php

namespace App\Modules\Survey\Entities;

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


    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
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
}
