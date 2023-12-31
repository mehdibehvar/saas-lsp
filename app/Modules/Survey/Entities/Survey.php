<?php

namespace App\Modules\Survey\Entities;

use App\Modules\Survey\Enums\SurveyItemType;
use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Enums\SurveyType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Survey extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $casts = [
        'allowed_roles'=> 'array',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime'
    ];
    protected $dates = [
        'starts_at',
        'ends_at'
    ];


    public function getIsQuizAttribute(): bool
    {
        return $this->attributes['type'] == SurveyType::Quiz->value;
    }

    public function getIsSmartFormAttribute(): bool
    {
        return $this->attributes['type'] == SurveyType::SmartForm->value;
    }

    public function getIsSimpleFormAttribute(): bool
    {
        return $this->attributes['type'] == SurveyType::SimpleForm->value;
    }

    public function getTypeInPersianAttribute(): string
    {
        return SurveyType::tryFrom($this->attributes['type'])->toPersian();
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
            ->whereNotIn('type', [
                SurveyItemType::Payment->value,
                SurveyItemType::Page->value,
                SurveyItemType::WelcomePage->value,
                SurveyItemType::ThanksPage->value
            ])->orderByRaw('-ord DESC');
    }

    public function itemsByCandidate(): HasMany
    {
        return $this->hasMany(SurveyItem::class)
            ->where(function ($query) {
                return $query->where('type', SurveyItemType::DropdownList->value)->orWhere('type', SurveyItemType::MultipleChoice->value);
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

    public function candidates(): BelongsToMany
    {
        return $this->belongsToMany(Candidate::class, 'survey_candidate', 'survey_id', 'candidate_id');
    }
}
