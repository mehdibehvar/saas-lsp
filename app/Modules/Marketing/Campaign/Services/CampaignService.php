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

namespace App\Modules\Marketing\Campaign\Services;

use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\CouponEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class CampaignService
{
    public static function lazyLoadCampaign(Collection|LengthAwarePaginator $model): Collection|LengthAwarePaginator
    {
        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();

        $entityIds  = $model->pluck('id')->filter()->toArray();
        if (! $model->first()) {
            return $model;
        }
        $entityType = $model->first()->getMorphClass();

        $globalCampaign = self::getGlobalPrimaryCampaigns()->first();
        $campaigns      = self::getPrimaryCampaignForEntities($entityType, $entityIds);

        foreach ($model as $item) {
            if (null !== $globalCampaign) {
                $item->primaryCampaign = $globalCampaign;

                continue;
            }
            $campaign              = $campaigns->where('entity_id', $item->id)->first();
            $item->primaryCampaign = $campaign;
        }

        return $model;
    }

    public static function getCampaignBanner(): ?Campaign
    {
        return self::getPrimaryCampaignForBanner()->first();
    }

    private static function getCommonCampaignQuery(): Builder
    {
        $couponTable   = (new Coupon())->getTable();
        $campaignTable = (new Campaign())->getTable();
        $now           = now();

        return Campaign::query()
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
            ->join($couponTable, static function ($join) use ($couponTable, $campaignTable): void {
                $join
                    ->on("{$couponTable}.owner_id", '=', "{$campaignTable}.id")
                    ->where("{$couponTable}.owner_type", '=', $campaignTable)
                    ->where("{$couponTable}.available_count", '>', 0)
                    ->whereDate("{$couponTable}.expires_at", '>', now())
                ;
            })
            ->where("{$campaignTable}.is_active", '=', true)
            ->whereDate("{$campaignTable}.starts_at", '<=', $now)
            ->whereDate("{$campaignTable}.ends_at", '>=', $now)
            ->orderByDesc("{$couponTable}.value")
            ->orderBy("{$campaignTable}.ends_at", 'ASC')
        ;
    }

    private static function getPrimaryCampaignForEntities(string $entityType, array $entityIds): Collection
    {
        $couponEntityTable = (new CouponEntity())->getTable();
        $couponTable       = (new Coupon())->getTable();

        return self::getCommonCampaignQuery()
            ->addSelect("{$couponEntityTable}.entity_id as entity_id")
            ->join($couponEntityTable, static fn ($join) => $join
                ->on("{$couponEntityTable}.coupon_id", '=', "{$couponTable}.id")
                ->where("{$couponEntityTable}.entity_type", $entityType)
                ->whereIn("{$couponEntityTable}.entity_id", $entityIds))
            ->groupBy('entity_id')
            ->get()
        ;
    }

    private static function getGlobalPrimaryCampaigns(): Collection
    {
        return self::getCommonCampaignQuery()
            ->doesntHave('coupons.couponEntities')
            ->get()
        ;
    }

    private static function getPrimaryCampaignForBanner(): Collection
    {
        $campaignTable = (new Campaign())->getTable();
        $baseQuery = self::getCommonCampaignQuery()
            ->where("{$campaignTable}.banner_display_state", '=', true);

        $globalCampaign = (clone $baseQuery)
            ->doesntHave('coupons.couponEntities')
            ->get();
        if (!$globalCampaign->isEmpty()) {
            return $globalCampaign;
        }

        return $baseQuery->get();
    }
}
