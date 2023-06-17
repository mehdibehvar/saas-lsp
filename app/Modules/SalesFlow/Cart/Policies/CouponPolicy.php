<?php

namespace App\Modules\SalesFlow\Cart\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Coupon;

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
}
