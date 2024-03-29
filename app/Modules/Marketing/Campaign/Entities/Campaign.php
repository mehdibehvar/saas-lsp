<?php

declare(strict_types=1);

namespace App\Modules\Marketing\Campaign\Entities;

use App\Core\ShortLink\Entities\ShortLink;
use App\Models\BaseModel;
use App\Modules\Marketing\Campaign\DTOs\CampaignData;
use App\Modules\Marketing\UtmLog\Entities\UtmLog;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read int $id
 * @property string $title
 * @property string $slug
 * @property string $description
 * @property string $landing_url
 * @property bool $is_active
 * @property Carbon $starts_at
 * @property Carbon $ends_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read Carbon $deleted_at
 * @property-read Collection<Coupon> $coupons
 * @property-read Collection<ShortLink> $shortLinks
 * @property-read Collection<UtmLog> $utmLogs
 */
class Campaign extends BaseModel
{
    use SoftDeletes;

    protected $table = 'marketing_campaigns';

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $dates = [
        'starts_at',
        'ends_at',
    ];

    public function prepareCampaign(CampaignData $campaignData): self
    {
        $this->title = $campaignData->title;
        $this->slug = $campaignData->slug;
        $this->description = $campaignData->description;
        $this->landing_url = $campaignData->landingUrl;
        $this->is_active = $campaignData->isActive();
        $this->starts_at = $campaignData->startsAt->startOfDay();
        $this->ends_at = $campaignData->endsAt->endOfDay();

        return $this;
    }

    public function isActive(): bool
    {
        return $this->is_active && now()->between($this->starts_at, $this->ends_at);
    }

    public function coupons(): MorphMany
    {
        return $this->morphMany(Coupon::class, 'owner');
    }

    public function findPrimaryCoupon(): ?Coupon
    {
        return $this->coupons
            ->sortByDesc('value')
            ->first();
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
