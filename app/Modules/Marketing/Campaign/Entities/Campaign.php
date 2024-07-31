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

namespace App\Modules\Marketing\Campaign\Entities;

use App\Core\ShortLink\Entities\ShortLink;
use App\Models\BaseModel;
use App\Modules\Marketing\UtmLog\Entities\UtmLog;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int    $id
 * @property string $title
 * @property string $slug
 * @property string $description
 * @property string $landing_url
 * @property bool   $is_active
 * @property bool   $banner_display_state
 * @property Carbon $starts_at
 * @property Carbon $ends_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 *
 * Relations
 * @property Collection<Coupon>    $coupons
 * @property Collection<ShortLink> $shortLinks
 * @property Collection<UtmLog>    $utmLogs
 *
 * Accessors
 * @property bool $is_activate
 */
class Campaign extends BaseModel
{
    use SoftDeletes;

    protected $table = 'marketing_campaigns';

    protected $casts = [
        'is_active'            => 'boolean',
        'banner_display_state' => 'boolean',
    ];

    protected $dates = [
        'starts_at',
        'ends_at',
    ];

    public function isActivate(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => $this->is_active && Carbon::now()->between($this->starts_at, $this->ends_at),
        );
    }

    public function coupons(): MorphMany
    {
        return $this->morphMany(Coupon::class, 'owner');
    }

    public function findPrimaryCoupon(): ?Coupon
    {
        return $this->coupons
            ->sortByDesc('value')
            ->first()
        ;
    }

    public function shortLinks(): MorphMany
    {
        return $this->morphMany(ShortLink::class, 'entity');
    }

    public function utmLogs(): HasMany
    {
        return $this->hasMany(UtmLog::class, 'campaign', 'slug');
    }
}
