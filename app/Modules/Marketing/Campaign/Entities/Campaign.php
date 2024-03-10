<?php

namespace App\Modules\Marketing\Campaign\Entities;

use App\Core\ShortLink\Entities\ShortLink;
use App\Models\BaseModel;
use App\Modules\Marketing\Campaign\DTOs\CampaignData;
use App\Modules\Marketing\UtmLog\Entities\UtmLog;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\CouponEntity;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read integer $id
 * @property string $title
 * @property string $slug
 * @property string $description
 * @property string $landing_url
 * @property boolean $is_active
 *
 * @property Carbon $starts_at
 * @property Carbon $ends_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read Carbon $deleted_at
 *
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

    // TODO: move getPrimaryCampaign method to repository.
    public static function getPrimaryCampaign(
        ?string $entityType = null,
        ?int $entityId = null,
        bool $withSpecifics = false//TODO: need refactor
    ): array {
        $couponTable   = (new Coupon)->getTable();
        $campaignTable = (new self)->getTable();
        $now           = now();

        $couponsIds = CouponEntity::query()
            ->where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->pluck('coupon_id')
            ->toArray();


        $globalCamp = self::query()
            ->select([
                "$campaignTable.id",
                "$campaignTable.title",
                "$campaignTable.slug",
                "$campaignTable.landing_url",
                "$campaignTable.description",
                "$campaignTable.starts_at",
                "$campaignTable.ends_at",
                "$couponTable.id as coupon_id",
                "$couponTable.label as coupon_label",
                "$couponTable.type as coupon_type",
                "$couponTable.value as coupon_value",
            ])
            ->join($couponTable, function ($join) use ($couponTable, $campaignTable, $entityType, $entityId, $withSpecifics) {
                $join
                    ->on("$couponTable.owner_id", '=', "$campaignTable.id")
                    ->where("$couponTable.owner_type", '=', $campaignTable)
                    ->where("$couponTable.available_count", '>', 0);
            })
            ->whereIn("$couponTable.id", $couponsIds)
            ->where("$campaignTable.is_active", '=', true)
            ->whereDate("$campaignTable.starts_at", '<=', $now)
            ->whereDate("$campaignTable.ends_at", '>=', $now)
            ->orderByDesc("$couponTable.value")
            ->orderBy("$campaignTable.ends_at", 'ASC')
            ->first();

        /*$globalCamp = self::query()
            ->select([
                "$campaignTable.id",
                "$campaignTable.title",
                "$campaignTable.slug",
                "$campaignTable.landing_url",
                "$campaignTable.description",
                "$campaignTable.starts_at",
                "$campaignTable.ends_at",
                "$couponTable.id as coupon_id",
                "$couponTable.label as coupon_label",
                "$couponTable.type as coupon_type",
                "$couponTable.value as coupon_value",
            ])
            ->join($couponTable, function ($join) use ($couponTable, $campaignTable, $entityType, $entityId, $withSpecifics) {
                $join->on("$couponTable.owner_id", '=', "$campaignTable.id")
                    ->where("$couponTable.owner_type", '=', $campaignTable)
                    ->where("$couponTable.available_count", '>', 0)
                    ->where(function ($query) use ($couponTable, $entityType, $entityId, $withSpecifics) {
                        $query
                            ->when(!$withSpecifics, function ($query) use ($couponTable) {
                                return $query->whereNull("$couponTable.applicable_entities")
                                    ->orWhereJsonLength("$couponTable.applicable_entities", 0);
                            })
                            ->when(
                                !is_null($entityType) && !is_null($entityId),
                                function ($query) use ($couponTable, $entityType, $entityId) {
                                    $query->orWhereJsonContains("$couponTable.applicable_entities->$entityType", (string) $entityId);
                                }
                            );
                    });
            })
            ->where("$campaignTable.is_active", '=', true)
            ->whereDate("$campaignTable.starts_at", '<=', $now)
            ->whereDate("$campaignTable.ends_at", '>=', $now)
            ->orderByDesc("$couponTable.value")
            ->orderBy("$campaignTable.ends_at", 'ASC')
            ->first();

        if (is_null($globalCamp) && !$withSpecifics) {
            return self::getPrimaryCampaign(
                $entityType,
                $entityId,
                true
            );
        }*/

        return $globalCamp?->toArray() ?? [];
    }

    public function prepareCampaign(CampaignData $campaignData): self
    {
        $this->title       = $campaignData->title;
        $this->slug        = $campaignData->slug;
        $this->description = $campaignData->description;
        $this->landing_url = $campaignData->landingUrl;
        $this->is_active   = $campaignData->isActive();
        $this->starts_at   = $campaignData->startsAt->startOfDay();
        $this->ends_at     = $campaignData->endsAt->endOfDay();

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
