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
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use App\Modules\SalesFlow\Cart\Exceptions\Business\CouponException;
use App\Modules\SalesFlow\Cart\Http\Filters\CouponFilter;
use App\Modules\SalesFlow\Cart\Mappers\CouponMapper;
use App\Modules\SalesFlow\Cart\Services\CouponService;
use App\Modules\SalesFlow\Cart\Validators\CouponValidator;
use App\Services\EntitiesMapService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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
        $validator   = CouponValidator::validateOrFail($request->all());
        $ownerEntity = EntitiesMapService::getEntity(
            $validator->get('owner_type'),
            $validator->get('owner_id')
        );
        $data          = CouponMapper::mapRequestToDTO($request, $ownerEntity);
        $couponService = resolve(CouponService::class);

        try {
            if ($coupon->exists) {
                $couponService->update($coupon, $data);

                return JsonResponse::success('کوپن با موفقیت ذخیره شد.');
            }

            $couponService->create($data);

            return JsonResponse::success('کوپن با موفقیت ذخیره شد.');
        } catch (CouponException $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), compact('exception'));

            return JsonResponse::error('کدتخفیف مورد نظر ذخیره نشد، لطفا بعدا تلاش کنید');
        }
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
