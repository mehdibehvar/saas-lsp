<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Payment\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Utilities\CouponUtility;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;

// TODO: develop GatewayPolicies.
class GatewayPolicy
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

    public function update(User $user, Gateway $gateway): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Gateway $gateway): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function pay(User $user, Cart $cart, Gateway $gateway)
    {
        if (!$gateway->isActive()) {
            return AccessResponse::deny('درگاه انتخاب شده فعال نمی باشد.');
        }

        if ($this->hasInactiveCoupon($cart)) {
            return AccessResponse::deny('کدتخفیف استفاده شده غیرفعال می باشد.');
        }

        if ($cart->status->isPaid()) {
            return AccessResponse::deny('سبد شما قبلا پرداخت شده است.');
        }

        return AccessResponse::allow();
    }

    public function responsePay(User $user, Payment $payment)
    {
        if ($payment->status->isPaid()) {
            return AccessResponse::deny('سبد شما قابل پرداخت نمی باشد.');
        }

        return AccessResponse::allow();
    }

    private function hasInactiveCoupon(Cart $cart): bool
    {
        /** @var Coupon $coupon */
        foreach (CouponUtility::getAllCartCoupons($cart) as $coupon) {
            if (! $coupon->isActive()) {
                return true;
            }
        }

        return false;
    }
}
