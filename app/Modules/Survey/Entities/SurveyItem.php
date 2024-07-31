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
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\Survey\Enums\SurveyItemType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @method static Builder search(?string $searchKey, bool $inClient = false)
 */
class SurveyItem extends BaseModel implements HasCoreMedia
{
    use HasFactory;
    use InteractsWithCoreMedia;

    protected $guarded = ['id'];

    protected $table = 'survey_items';

    protected $casts = [
        'validation_rules' => 'array',
        'payload'          => 'array',
    ];

    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(SurveyOption::class);
    }

    public function getIsPaidAttribute()
    {
        $type = $this->attributes['type'];
        if ($type !== SurveyItemType::Payment->value || !auth()->check()) {
            return false;
        }

        return CartItem::query()
            ->where('entity_type', $this->table)
            ->whereEntityId($this->attributes['id'])
            ->whereHas('cart', static function ($q): void {
                $q->where('user_id', auth()->id())->where('status', CartStatus::PAID->value);
            })
            ->exists()
        ;
    }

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
                    ->orWhere('description', 'LIKE', "%{$searchKey}%")
                ;
            })
        ;
    }
}
