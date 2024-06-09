<?php

namespace App\Modules\SalesFlow\Cart\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Events\CouponUnapplied;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplier;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplierException;
use App\Modules\SalesFlow\Cart\Validators\ApplyCouponValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CouponController extends Controller
{
    public function apply(Request $request, Cart $cart)
    {
        $validator = ApplyCouponValidator::fromRequest($request->all());
        if ($validator->hasErrors() or $validator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        try {
           $coupon = (new CouponApplier($cart, $validator->get('coupon'), Auth::user()))->apply();
        }catch (CouponApplierException $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }

        return JsonResponse::success('کدتخفیف برروی سبد شما اعمال شد.', [
            'coupon_id'=> $coupon->id,
        ]);
    }

    public function unapply(Cart $cart, Coupon $coupon)
    {
        $cart->coupon_id = null;
        $cart->save();
        $cart->items()->update(['coupon_id' => null]);

        event(new CouponUnapplied($coupon, $cart, Auth::user()));

        return JsonResponse::success('کدتخفیف حذف شد.');
    }
}
