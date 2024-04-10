<?php

namespace App\Modules\Marketing\Campaign\Services;

use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\CouponEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class CampaignService
{
    public static function getPrimaryCampaign(string $entityType, array $entityIds = null): Model|Collection|null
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
            )->get();
        }

        return $query->first();
    }

    public static function lazyLoadCampaign(Model|Collection|LengthAwarePaginator $model): Model|Collection|LengthAwarePaginator|null
    {
        if ($model instanceof Model) {
            $entityIds = [$model->id];
            $entityType = $model->getMorphClass();
            $model = collect([$model]);
        } else {
            $entityIds = $model->pluck('id')->toArray();
            $entityType = $model[0]->getMorphClass();
        }

        $defaultCampaign = self::getPrimaryCampaign($entityType);
        $campaigns = self::getPrimaryCampaign($entityType, $entityIds);

        foreach ($model as $item) {
            $campaign = $campaigns->where('entity_id', $item->id)->first();
            $item->primaryCampaign = $campaign;
            if (! $campaign) {
                $item->primaryCampaign = $defaultCampaign;
            }
        }

        return $model->count() === 1 ? $model->first() : $model;
    }
}
