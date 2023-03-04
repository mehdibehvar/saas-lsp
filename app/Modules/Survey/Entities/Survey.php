<?php

namespace App\Modules\Survey\Entities;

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


    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Survey', 'ارزیابی');
	}

    public function items(): HasMany
    {
        return $this->hasMany(SurveyItem::class);
    }

    public function itemsByScore(): HasMany
    {
        return $this->hasMany(SurveyItem::class)
            ->where('type', '!=',SurveyItemType::Payment->value)
            ->where('type','!=',SurveyItemType::Page->value)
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
