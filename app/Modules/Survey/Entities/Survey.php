<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Survey\Entities;

use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Models\BaseModel;
use App\Modules\Survey\Enums\SurveyItemType;
use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Enums\SurveyType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Survey extends BaseModel implements HasCoreMedia
{
    use HasFactory;
    use InteractsWithCoreMedia;

    protected $guarded = ['id'];
    protected $casts   = [
        'allowed_roles' => 'array',
        'starts_at'     => 'datetime',
        'ends_at'       => 'datetime',
    ];
    protected $dates = [
        'starts_at',
        'ends_at',
    ];

    public function scopeSearch(Builder $query, ?string $searchKey, bool $inClient = false)
    {
        if (empty($searchKey)) {
            return $query;
        }

        return $query
            ->where(static function (Builder $query) use ($searchKey, $inClient): void {
                $query
                    ->when(!$inClient, static function (Builder $query) use ($searchKey): void {
                        $query->orWhere('id', '=', $searchKey);
                    })
                    ->orWhere('title', 'LIKE', "%{$searchKey}%")
                    ->orWhere('slug', 'LIKE', "%{$searchKey}%")
                ;
            })
        ;
    }

    /**
     * Scope a query to only include users of a given type.
     *
     * @param Builder $query
     * @param string $slug
     *
     * @return Builder
     */
    public function scopeActive(Builder $query, string $slug): Builder
    {
        return $query
            ->whereSlug($slug)
            ->whereStatus(SurveyStatus::Published->value)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ;
    }

    public function getIsQuizAttribute(): bool
    {
        return $this->attributes['type'] === SurveyType::Quiz->value;
    }

    public function getIsSmartFormAttribute(): bool
    {
        return $this->attributes['type'] === SurveyType::SmartForm->value;
    }

    public function getIsSimpleFormAttribute(): bool
    {
        return $this->attributes['type'] === SurveyType::SimpleForm->value;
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
                SurveyItemType::ThanksPage->value,
            ])->orderByRaw('-ord DESC')
        ;
    }

    public function itemsByCandidate(): HasMany
    {
        return $this->hasMany(SurveyItem::class)
            ->where(static function ($query) {
                return $query->where('type', SurveyItemType::DropdownList->value)
                    ->orWhere('type', SurveyItemType::MultipleChoice->value);
            })
            ->orderByRaw('-ord DESC')->with('options')
        ;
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
