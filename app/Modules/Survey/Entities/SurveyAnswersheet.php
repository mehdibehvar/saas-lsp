<?php

namespace App\Modules\Survey\Entities;

use App\Core\General\Utilities\DateTime;
use App\Core\User\Entities\User;
use App\Modules\Survey\Enums\SurveyAnswersheetType;
use App\Modules\Survey\Enums\SurveyItemType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use Illuminate\Support\Str;

class SurveyAnswersheet extends Model
{
    protected static function booted()
    {
        static::created(function ($model) {
            $model->generateUniqueHash();
        });
    }

    use HasFactory;
    use EntityHasMetadataTrait;

    protected $guarded = ['id'];
    protected $casts = [
        'answers' => 'array',
        'candidate_scores' => 'array',
        'selected_candidates' => 'array',
        'last_answer_at' => 'datetime',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function getCreatedAtInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
    }

    public function getStartsAtInPersianAttribute(): ?string
    {
        $startsAt = $this->attributes['starts_at'];
        if (is_null($startsAt)) {
            return null;
        }
        return DateTime::toPersianDate($startsAt, '%d %B %Y، H:i');
    }

    public function getEndsAtInPersianAttribute(): ?string
    {
        $endAt = $this->attributes['ends_at'];
        if (is_null($endAt)) {
            return null;
        }
        return DateTime::toPersianDate($endAt, '%d %B %Y، H:i');
    }

    public function getRealAnswersAttribute(): array
    {
        return collect($this->answers)->filter(function ($item) {
            return $item['type'] != SurveyItemType::Page->value &&
                $item['type'] != SurveyItemType::WelcomePage->value &&
                $item['type'] != SurveyItemType::SelectCandidate->value &&
                $item['type'] != SurveyItemType::QuizResult->value &&
                $item['type'] != SurveyItemType::Payment->value &&
                $item['type'] != SurveyItemType::ThanksPage->value;
        })->toArray();
    }

    public function getAutoCorrectAnswersAttribute(): array
    {
        return collect($this->answers)->filter(function ($item) {
            return $item['type'] == SurveyItemType::MultipleChoice->value ||
                $item['type'] == SurveyItemType::DropdownList->value;
        })->values()->toArray();
    }

    public function getStatusInPersianAttribute(): string
    {
        return SurveyAnswersheetType::tryFrom($this->attributes['status'])->toPersian();
    }

    public function getIsFinishedAttribute()
    {
        return !is_null($this->attributes['ends_at']);
    }

    public function generateUniqueHash()
    {
        $this->hash = Str::random(8); // Generate a random code
        $this->save();
    }


    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Survey answer sheet', 'پاسخ نامه ارزیابی');
    }

    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
