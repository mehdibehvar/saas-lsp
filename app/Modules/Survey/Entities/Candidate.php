<?php

namespace App\Modules\Survey\Entities;

use App\Utilities\DateTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    protected $table = "survey_candidates";
    protected $guarded = ['id'];
    protected $casts = [
        'custom_voices' => 'array',
    ];

    public function getCreatedAtInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
    }

    public function surveys()
    {
        return $this->belongsToMany(Survey::class, 'survey_candidate', 'candidate_id', 'survey_id');
    }
}
