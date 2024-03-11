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

namespace App\Modules\SalesFlow\Cart\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\DTOs\CouponData;
use App\Modules\SalesFlow\Cart\DTOs\CouponEntitiesDTO;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\CouponEntity;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use App\Modules\SalesFlow\Cart\Http\Filters\CouponFilter;
use App\Modules\SalesFlow\Cart\Validators\CouponValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CouponController
{
    public function list(Request $request)
    {
        $coupons = (new CouponFilter())
            ->withCount(['paidCarts'])
            ->with(['paidCarts'])
            ->search($request->get('s'))
            ->type($request->get('type'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        foreach ($coupons as $coupon) {
            $coupon->total_paid_carts_price       = $coupon->carts->sum('final_price');
            $coupon->total_applied_discount_price = (
                $coupon->carts->sum('total_price') - $coupon->total_paid_carts_price
            );
        }

        $types = CouponType::cases();

        return WebResponse::view(
            'modules.salesflow.coupon.list',
            compact('coupons', 'types')
        );
    }

    public function createOrUpdate(Request $request, Coupon $coupon)
    {
        $validator      = CouponValidator::validateOrFail($request->all());
        $expiresAt      = $validator->get('expires_at');
        $expiresAt      = $expiresAt ? Carbon::parse($expiresAt) : null;
        $availableCount = $validator->get('capacity')
            - ($coupon->paidCarts()->count() + $coupon->paidItems()->count());

        $data = new CouponData(
            UserService::userId(),
            $validator->get('label'),
            CouponType::from($validator->get('type')),
            (int) $validator->get('value'),
            (int) $validator->get('capacity'),
            $availableCount
        );
        $data
            ->setExpiresAt($expiresAt)
            ->setMustHaveEntities($validator->get('must_have_entities'))
            ->setMinCartPrice($validator->get('min_cart_price'))
            ->setLimitPerUser($validator->get('limit_per_user'))
            ->setApplySeparatelyToAll((bool) $validator->get('apply_separately_to_all'))
            ->setOwnerType($validator->get('owner_type'))
            ->setOwnerId($validator->get('owner_id'))
        ;

        $couponData = $data->toArray();
        $coupon = Coupon::query()->updateOrCreate(
            ['label' => $data->label],
            $couponData
        );
        $couponEntitiesData = CouponEntitiesDTO::fromRequest($request, $coupon->id);
        $mustBeDeletedIds = array_diff(
            $coupon->couponEntities->pluck('id')->toArray(),
            $couponEntitiesData->allAsCollection()->pluck('id')->toArray()
        );
        CouponEntity::query()->whereIn('id', $mustBeDeletedIds)->delete();

        foreach ($couponEntitiesData->allAsArray() as $couponEntity) {
            CouponEntity::query()
                ->updateOrCreate(
                    [
                        'coupon_id' => $couponEntity['coupon_id'],
                        'entity_type' => $couponEntity['entity_type'],
                        'entity_id' => $couponEntity['entity_id'],
                    ]
                );
        }

        return JsonResponse::success('کوپن با موفقیت ذخیره شد.');
    }

    public function edit(Coupon $coupon)
    {
        return WebResponse::view(
            'modules.salesflow.coupon.form',
            compact('coupon')
        );
    }

    public function delete(Coupon $coupon)
    {
        if ($coupon->items()->exists() || $coupon->carts()->exists()) {
            return JsonResponse::error('این کدتخفیف را نمی توانید حذف کنید.');
        }
        $coupon->delete();

        return JsonResponse::success('کوپن با موفقیت حذف شد.');
    }
}
