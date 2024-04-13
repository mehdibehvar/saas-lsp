<?php

namespace App\Modules\Marketing\Campaign\Services;

use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\CouponEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class CampaignService
{
    private static function getPrimaryCampaign(string $entityType, array $entityIds = [], bool $global = false): Collection
    {
        $couponTable = (new Coupon())->getTable();
        $couponEntityTable = (new CouponEntity())->getTable();
        $campaignTable = (new Campaign())->getTable();
        $now = now();

        $query = Campaign::query()
            ->select([
                "{$campaignTable}.id",
                "{$campaignTable}.title",
                "{$campaignTable}.slug",
                "{$campaignTable}.landing_url",
                "{$campaignTable}.description",
                "{$campaignTable}.starts_at",
                "{$campaignTable}.ends_at",
                "{$couponTable}.id as coupon_id",
                "{$couponTable}.label as coupon_label",
                "{$couponTable}.type as coupon_type",
                "{$couponTable}.value as coupon_value",
            ])
            ->join($couponTable, function ($join) use ($couponTable, $campaignTable) {
                $join
                    ->on("{$couponTable}.owner_id", '=', "{$campaignTable}.id")
                    ->where("{$couponTable}.owner_type", '=', $campaignTable)
                    ->where("{$couponTable}.available_count", '>', 0);
            })
            ->where("{$campaignTable}.is_active", '=', true)
            ->whereDate("{$campaignTable}.starts_at", '<=', $now)
            ->whereDate("{$campaignTable}.ends_at", '>=', $now)
            ->orderByDesc("{$couponTable}.value")
            ->orderBy("{$campaignTable}.ends_at", 'ASC');

        if (! empty($entityIds)) {
            return $query->addSelect(
                "{$couponEntityTable}.entity_id as entity_id",
            )->join(
                $couponEntityTable,
                fn ($join) => $join
                    ->on("{$couponEntityTable}.coupon_id", '=', "$couponTable.id")
                    ->where("{$couponEntityTable}.entity_type", $entityType)
                    ->whereIn("{$couponEntityTable}.entity_id", $entityIds)
            )->groupBy('entity_id')->get();
        }

        if (! $global) {
            return $query->doesntHave('coupons.couponEntities')->get();
        }

        return $query->get();
    }

    public static function lazyLoadCampaign(Collection|LengthAwarePaginator $model): Collection|LengthAwarePaginator
    {
        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();

        $entityIds = $model->pluck('id')->filter()->toArray();
        $entityType = $model->first()->getMorphClass();

        $defaultCampaign = self::getPrimaryCampaign($entityType)->first();
        $campaigns = self::getPrimaryCampaign($entityType, $entityIds);

        foreach ($model as $item) {
            $campaign = $campaigns->where('entity_id', $item->id)->first();
            $item->primaryCampaign = $campaign;
            if (! $campaign) {
                $item->primaryCampaign = $defaultCampaign;
            }
        }

        return $model;
    }

    public static function getCampaignBanner(string $entityType): ?Campaign
    {
        return self::getPrimaryCampaign($entityType, [], true)->first();
    }
}
