<?php

namespace App\Modules\SalesFlow\Cart\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\DTOs\CouponData;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use App\Modules\SalesFlow\Cart\Http\Filters\CouponFilter;
use App\Modules\SalesFlow\Cart\Validators\CouponValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CouponController
{
    public function list(Request $request)
    {
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $coupons = (new CouponFilter)
            ->search($request->get('s'))
            ->type($request->get('type'))
            ->orderByDesc('created_at')
            ->paginate($paginatePerPage);

        return WebResponse::view(
            'modules.salesflow.coupon.list',
            compact('coupons')
        );
    }

    public function createOrUpdate(Request $request, Coupon $coupon)
    {
        $validator = CouponValidator::validateOrFail($request->all());
        $expiresAt = $validator->get('expires_at');
        $expiresAt = $expiresAt ? Carbon::parse($expiresAt) : null;
        $data = new CouponData(
            UserService::userId(),
            $validator->get('label'),
            CouponType::from($validator->get('type')),
            $validator->get('value'),
            $validator->get('capacity'),
            $coupon->available_count ?? $validator->get('capacity'),
        );
        $data
            ->setExpiresAt($expiresAt)
            ->setApplicableUsers($validator->get('applicable_users'))
            ->setApplicableEntities($validator->get('applicable_entities'))
            ->setMustHaveEntities($validator->get('must_have_entities'))
            ->setMinCartPrice($validator->get('min_cart_price'))
            ->setLimitPerUser($validator->get('limit_per_user'))
            ->setApplySeparatelyToAll((bool) $validator->get('apply_separately_to_all'))
            ->setOwnerType($validator->get('owner_type'))
            ->setOwnerId($validator->get('owner_id'));

        $coupon->prepareCoupon($data)->save();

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
