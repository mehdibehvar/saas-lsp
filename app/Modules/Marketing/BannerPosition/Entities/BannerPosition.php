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

namespace App\Modules\Marketing\BannerPosition\Entities;

use App\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int         $id
 * @property string      $slug
 * @property string      $banner_type
 * @property string      $name_fa
 * @property null|int    $width
 * @property null|int    $height
 * @property null|array  $payload
 * @property null|Carbon $created_at
 * @property null|Carbon $updated_at
 */
class BannerPosition extends BaseModel
{
    public const READONLY_MESSAGE = 'This entity is readonly and cannot be modified';

    protected $table = 'marketing_banner_positions';

    protected $guarded = [];

    public function banners(): HasMany
    {
        return $this->hasMany(BannerPositionSlides::class);
    }

    protected static function boot(): void
    {
        parent::boot();

        static::saving(static function ($model): void {
            throw new \Exception(self::READONLY_MESSAGE);
        });

        static::deleting(static function ($model): void {
            throw new \Exception(self::READONLY_MESSAGE);
        });
    }
}
