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

namespace App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Checkers;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\General\Utilities\PriceFormatter;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Contracts\ApplyChecker;

class CheckMinCartPrice extends ApplyChecker
{
    private const ACCESS_DENY = 'مبلغ سبد شما باید بیشتر از %s باشد';

    public function check(User $user, Coupon $coupon, Cart $cart): AccessResponse
    {
        if ($coupon->isCartPriceLessThanMinCartPrice($cart)) {
            return AccessResponse::deny(
                sprintf(self::ACCESS_DENY, PriceFormatter::normal($coupon->min_cart_price))
            );
        }

        return parent::check($user, $coupon, $cart);
    }
}
