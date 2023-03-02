<?php

namespace App\Modules\Survey\Entities;

use App\Modules\Survey\Enums\SurveyItemType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Survey extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime'
    ];
    protected $dates = [
        'starts_at',
        'ends_at'
    ];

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
            //->where('type', SurveyItemType::MultipleChoice->value)
            //->orWhere('type', SurveyItemType::DropdownList->value)
            ->orderByRaw('-ord DESC')->with('options');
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
