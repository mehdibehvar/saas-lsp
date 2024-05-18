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

namespace App\Modules\HR\Shared\Entities;

use App\Core\General\Utilities\Lang;
use App\Core\Platform\Entities\Setting;
use App\Models\BaseModel;
use App\Modules\HR\Shared\Database\factories\PositionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @method static Builder search(?string $searchKey, bool $inClient = false)
 */
class Position extends BaseModel
{
    use HasFactory;

    public $table = 'hr_positions';

    protected $casts = [
        'team_ids' => 'array',
        'meta'     => 'array',
        'roles'    => 'array',
    ];

    protected $guarded = [];

    public static function newFactory(): PositionFactory
    {
        return PositionFactory::new();
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public function getWorkHoursAttribute(): string
    {
        return $this->meta['work_hours'] ?? '';
    }

    public function getWorkHoursInPersianAttribute(): string
    {
        return Lang::toPersian($this->getWorkHoursAttribute());
    }

    public function getMaxSalaryAttribute(): int
    {
        return isset($this->meta['min_salary']) ? (int) $this->meta['min_salary'] : 0;
    }

    public function getMinSalaryAttribute(): int
    {
        return isset($this->meta['min_salary']) ? (int) $this->meta['min_salary'] : 0;
    }

    public function getMinSalaryInPersianAttribute(): string
    {
        return Lang::toPersianPrice($this->getMaxSalaryAttribute());
    }

    public function getMaxSalaryInPersianAttribute(): string
    {
        return Lang::toPersianPrice($this->getMaxSalaryAttribute());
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
                    ->orWhere('name_fa', 'LIKE', "%{$searchKey}%")
                    ->orWhere('name_en', 'LIKE', "%{$searchKey}%")
                ;
            })
        ;
    }

    public function mediaMimeTypeSettings(): HasMany
    {
        return $this->hasMany(Setting::class, 'value', 'id')->where([
            'module' => 'media',
            'key' => 'media_position_mime_types'
        ]);
    }
}
