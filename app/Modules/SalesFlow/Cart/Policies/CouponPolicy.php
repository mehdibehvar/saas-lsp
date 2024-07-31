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

namespace App\Modules\SalesFlow\Cart\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Policies\ApplyCoupon\Checkers\CheckCampaignCoupon;
use App\Modules\SalesFlow\Cart\Policies\ApplyCoupon\Checkers\CheckCartBelongsToUser;
use App\Modules\SalesFlow\Cart\Policies\ApplyCoupon\Checkers\CheckCouponApplicable;
use App\Modules\SalesFlow\Cart\Policies\ApplyCoupon\Checkers\CheckCouponAvailable;
use App\Modules\SalesFlow\Cart\Policies\ApplyCoupon\Checkers\CheckCouponEntitiesApplicable;
use App\Modules\SalesFlow\Cart\Policies\ApplyCoupon\Checkers\CheckCouponNotExpired;
use App\Modules\SalesFlow\Cart\Policies\ApplyCoupon\Checkers\CheckCouponUserLimit;
use App\Modules\SalesFlow\Cart\Policies\ApplyCoupon\Checkers\CheckMinCartPrice;
use Illuminate\Database\Eloquent\Builder;

class CouponPolicy extends Policy
{
    protected string $module = 'salesflow';

    public function apply(User $user, Coupon $coupon, Cart $cart)
    {
        $cartBelongsToUser = new CheckCartBelongsToUser();
        $cartBelongsToUser
            ->setNext(new CheckCouponNotExpired())
            ->setNext(new CheckCouponAvailable())
            ->setNext(new CheckCouponUserLimit())
            ->setNext(new CheckMinCartPrice())
            ->setNext(new CheckCouponApplicable())
            ->setNext(new CheckCouponEntitiesApplicable())
            ->setNext(new CheckCampaignCoupon())
        ;

        return $cartBelongsToUser->check($user, $coupon, $cart);
    }

    public function unapply(User $user, Coupon $coupon, Cart $cart)
    {
        if ($user->id !== $cart->user_id) {
            return AccessResponse::deny('این سبد خرید متعلق به شما نیست.');
        }

        if (!$this->isCouponAppliedOn($coupon, $cart)) {
            return AccessResponse::deny('این کدتخفیف به سبد شما تعلق ندارد.');
        }

        return AccessResponse::allow();
    }

    private function isCouponAppliedOn(Coupon $coupon, Cart $cart)
    {
        if ($cart->coupon_id === $coupon->id) {
            return true;
        }

        return $cart->items()
            ->whereHas(
                'coupon',
                static fn (Builder $query) => $query->where('id', '=', $coupon->id)
            )
            ->exists()
        ;
    }
}
