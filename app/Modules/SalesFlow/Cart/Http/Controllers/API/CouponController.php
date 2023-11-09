<?php

namespace App\Modules\SalesFlow\Cart\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Events\CouponApplied;
use App\Modules\SalesFlow\Cart\Events\CouponUnapplied;
use App\Modules\SalesFlow\Cart\Validators\ApplyCouponValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CouponController extends Controller
{
    public function apply(Request $request, Cart $cart)
    {
        $validator = ApplyCouponValidator::fromRequest($request->all());
        if ($validator->hasErrors() or $validator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        /* @var Coupon $coupon */
        $coupon = Coupon::query()
            ->where('label', '=', $validator->get('coupon'))
            ->first();

        $response = Gate::inspect('apply', [Coupon::class, $coupon, $cart]);
        if ($response->denied()) {
            return JsonResponse::unprocessableEntity($response->message());
        }

        if (!$coupon->apply_separately_to_all && $coupon->applicable_entities->isEmpty()) {
            $cart->coupon_id = $coupon->id;
            $cart->save();
        } elseif (!$coupon->applicable_entities->isEmpty()) {
            $map = EntitiesMap::allTableName();
            foreach ($coupon->applicable_entities->entities() as $table => $ids) {
                if (!$ids || !in_array($table, $map)) {
                    continue;
                }

                $cart->items()
                    ->where('entity_type', '=', $table)
                    ->whereIn('entity_id', $ids)
                    ->update(['coupon_id' => $coupon->id]);
            }
        } else {
            $cart->items()->update(['coupon_id' => $coupon->id]);
        }

        event(new CouponApplied($coupon, $cart, UserService::user()));

        return JsonResponse::success('کدتخفیف برروی سبد شما اعمال شد.');
    }

    public function unapply(Cart $cart, Coupon $coupon)
    {
        $cart->coupon_id = null;
        $cart->save();
        $cart->items()->update(['coupon_id' => null]);

        event(new CouponUnapplied($coupon, $cart, UserService::user()));

        return JsonResponse::success('کدتخفیف حذف شد.');
    }
}
