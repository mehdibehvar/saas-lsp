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
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Contracts\ApplyChecker;

class CheckCouponAvailable extends ApplyChecker
{
    private const ACCESS_DENY = 'محدودیت استفاده از این کدتخفیف به اتمام رسیده است';

    public function check(User $user, Coupon $coupon, Cart $cart): AccessResponse
    {
        if (!$this->isAvailable($coupon)) {
            return AccessResponse::deny(self::ACCESS_DENY);
        }

        return parent::check($user, $coupon, $cart);
    }

    private function isAvailable(Coupon $coupon): bool
    {
        return $coupon->available_count > 0;
    }
}
