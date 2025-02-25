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
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\CheckApplyCouponDTO;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Contracts\ApplyChecker;

class CheckMinCartPrice extends ApplyChecker
{
    // TODO سبد
    private const ACCESS_DENY = 'مبلغ سبد شما باید بیشتر از %s باشد';

    public function check(CheckApplyCouponDTO $DTO): AccessResponse
    {
        if ($this->isCartPriceLessThanMinCartPrice($DTO->totalPrice, $DTO->coupon->min_cart_price)) {
            return AccessResponse::deny(
                sprintf(self::ACCESS_DENY, PriceFormatter::normal($DTO->coupon->min_cart_price))
            );
        }

        return parent::check($DTO);
    }

    private function isCartPriceLessThanMinCartPrice(int $totalPrice, ?int $minCartPrice): bool
    {
        if (null === $minCartPrice) {
            return false;
        }

        return $minCartPrice > $totalPrice;
    }
}
