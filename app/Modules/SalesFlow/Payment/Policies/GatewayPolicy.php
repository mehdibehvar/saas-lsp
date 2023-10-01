<?php

namespace App\Modules\SalesFlow\Payment\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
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

    public function pay(User $user, Cart $cart)
    {
        if ($cart->hasInactiveCoupon()) {
            return AccessResponse::deny('کدتخفیف استفاده شده غیرفعال می باشد.');
        }

        if ($cart->status->isLocked()) {
            return AccessResponse::deny('سبد شما قابل پرداخت نمی باشد.');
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
}
