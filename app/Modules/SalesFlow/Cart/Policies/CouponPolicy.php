<?php

namespace App\Modules\SalesFlow\Cart\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;

class CouponPolicy extends Policy
{
    protected string $module = 'salesflow';

    public function apply(User $user, Coupon $coupon, Cart $cart)
    {
        if ($user->id != $cart->user_id) {
            return AccessResponse::deny('شما نمی توانید برروی این سبد کدتخفیف اعمال کنید.');
        }

        if ($cart->hasCoupon()) {
            return AccessResponse::deny('شما مجاز به استفاده از تنها یک کدتخفیف هستید.');
        }

        if (!$coupon->isActive()) {
            return AccessResponse::deny('کدتخفیف شما منقضی شده است.');
        }

        if ($coupon->hasUserUsedMoreThanLimitPerUser($user)) {
            return AccessResponse::deny('شما قبلا از این کدتخفیف استفاده کرده اید.');
        }

        if ($coupon->isCartPriceLessThanMinCartPrice($cart)) {
            return AccessResponse::deny('مبلغ سبد شما کمتر از حد مجاز است.');
        }

        if (!$coupon->isApplicableUser($user) || !$coupon->must_have_entities->haveUserEntities($user)) {
            return AccessResponse::deny('شما نمی توانید از این کدتخفیف استفاده کنید.');
        }

        if (!$coupon->applicable_entities->isApplicableCartEntities($cart)) {
            $text = $cart->items->count() > 1 ? 'محصولات' : 'محصول';

            return AccessResponse::deny("این کدتخفیف برای این $text قابل استفاده نیست.");
        }

        if (!is_null($coupon->ownerEntity) && $coupon->ownerEntity instanceof Campaign) {
            $marketingModuleIsActive = (bool) Platform::query()
                ->where('type', '=', PlatformType::Module)
                ->where('slug', '=', 'marketing')
                ->pluck('is_active')
                ->first();
            if (!$marketingModuleIsActive) {
                return AccessResponse::deny('شما نمی توانید از این کدتخفیف استفاده کنید.');
            }

            if (!$coupon->ownerEntity->isActive()) {
                return AccessResponse::deny('شما نمی توانید از این کدتخفیف استفاده کنید.');
            }
        }

        return AccessResponse::allow();
    }

    public function unapply(User $user, Coupon $coupon, Cart $cart)
    {
        if ($user->id != $cart->user_id) {
            return AccessResponse::deny('این سبد خرید متعلق به شما نیست.');
        }

        if (!$cart->hasSpecialCoupon($coupon)) {
            return AccessResponse::deny('این کدتخفیف به سبد شما تعلق ندارد.');
        }

        return AccessResponse::allow();
    }
}
