<?php

namespace App\Modules\Survey\Entities;

use App\Modules\Survey\Enums\SurveyItemType;
use App\Modules\Survey\Enums\SurveyStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Modules\Survey\Enums\SurveyItemType;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

class Survey extends Model
{
    use HasFactory;
    use EntityHasMetadataTrait;

    protected $guarded = ['id'];
    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime'
    ];
    protected $dates = [
        'starts_at',
        'ends_at'
    ];


    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Survey', 'ارزیابی');
	}

    public function items(): HasMany
    {
        return $this->hasMany(SurveyItem::class);
    }

    public function itemsSortByOrd()
    {
        return $this->hasMany(SurveyItem::class)->orderByRaw('-ord DESC');
    }

    public function itemsByScore(): HasMany
    {
        return $this->hasMany(SurveyItem::class)
            ->where('type', '!=', SurveyItemType::Payment->value)
            ->where('type', '!=', SurveyItemType::Page->value)
            ->orderByRaw('-ord DESC');
    }

    public function itemsByCandidate(): HasMany
    {
        return $this->hasMany(SurveyItem::class)
            ->where(function ($query){
                return $query->where('type',SurveyItemType::DropdownList->value)->orWhere('type',SurveyItemType::MultipleChoice->value);
            })
            ->orderByRaw('-ord DESC')->with('options');
    }

    /**
     * Scope a query to only include users of a given type.
     *
     * @param Builder $query
     * @param string $slug
     * @return Builder
     */
    public function scopeActive($query, $slug)
    {
        return $query
            ->whereSlug($slug)
            ->whereStatus(SurveyStatus::Published->value)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now());

    }

    public function answersheets(): HasMany
    {
        return $this->hasMany(SurveyAnswersheet::class);
    }

    public function candidates()
    {
        return $this->belongsToMany(Candidate::class, 'survey_candidate', 'survey_id', 'candidate_id');
    }
}
