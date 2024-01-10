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

namespace App\Core\Location\Entities;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class City extends BaseModel
{
    use HasFactory;
    protected $table = 'location_cities';
    public $timestamps = false;
    protected $perPage = 20;
    protected $guarded = [];

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function scopeSearch(Builder $query, ?string $searchKey = null): Builder
    {
        if (empty($searchKey)) {
            return $query;
        }

        return $query->where(static function (Builder $query) use ($searchKey): void {
            $query
                ->where('id', '=', $searchKey)
                ->orWhere('name', 'LIKE', "%{$searchKey}%")
                ->orWhere('name_en', 'LIKE', "%{$searchKey}%")
                ->orWhere('id', 'LIKE', "%{$searchKey}%")
            ;
        });
    }
}
