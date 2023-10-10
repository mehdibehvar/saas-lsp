<?php

namespace App\Modules\SalesFlow\Cart\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use Illuminate\Database\Eloquent\Builder;

// TODO: develop CouponPolicy.
class CouponPolicy
{
    public function viewAny(User $user): AccessResponse
    {
        // return AccessResponse::deny('message');
        return AccessResponse::allow();
    }

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Coupon $coupon): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Coupon $coupon): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function apply(User $user, Coupon $coupon, Cart $cart)
    {
        if ($user->id != $cart->user_id) {
            return AccessResponse::deny('شما نمی توانید برروی این سبد کدتخفیف اعمال کنید.');
        }

        if ($cart->coupon_id || $cart->items()->has('coupon')->exists()) {
            return AccessResponse::deny('شما مجاز به استفاده از تنها یک کدتخفیف هستید.');
        }

        if (! $coupon->isActive()) {
            return AccessResponse::deny('کدتخفیف شما منقضی شده است.');
        }

        if ($coupon->hasUserUsedTheCoupon($user)) {
            return AccessResponse::deny('شما قبلا از این کدتخفیف استفاده کرده اید.');
        }

        if ($coupon->min_cart_price && $cart->total_price < $coupon->min_cart_price) {
            return AccessResponse::deny('مبلغ سبد شما کمتر از حد مجاز است.');
        }

        if (! $coupon->isApplicableUser($user) || ! $coupon->haveUserEntities($user)) {
            return AccessResponse::deny('شما نمی توانید از این کدتخفیف استفاده کنید.');
        }

        if (! $coupon->isApplicableCartEntities($cart)) {
            $text = $cart->items->count() > 1 ? 'محصولات' : 'محصول';

            return AccessResponse::deny("این کدتخفیف برای این $text قابل استفاده نیست.");
        }

        return AccessResponse::allow();
    }

    public function unapply(User $user, Coupon $coupon, Cart $cart)
    {
        if ($user->id != $cart->user_id) {
            return AccessResponse::deny('این سبد خرید متعلق به شما نیست.');
        }

        if (
            $cart->coupon_id != $coupon->id &&
            ! $cart->items()->whereHas('coupon', function (Builder $query) use ($coupon) {
                $query->where('id', '=', $coupon->id);
            })->exists()) {
            return AccessResponse::deny('این کدتخفیف به سبد شما تعلق ندارد.');
        }

        return AccessResponse::allow();
    }
}
