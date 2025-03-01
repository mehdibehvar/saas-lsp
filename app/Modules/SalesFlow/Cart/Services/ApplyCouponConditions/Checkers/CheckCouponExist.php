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
use App\Modules\SalesFlow\Cart\Repositories\CouponRepository;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\CheckApplyCouponDTO;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Contracts\ApplyChecker;

class CheckCouponExist extends ApplyChecker
{
    private const ACCESS_DENY = 'کد تخفیف وارد شده معتبر نیست.';

    public function check(CheckApplyCouponDTO $DTO): AccessResponse
    {
        $coupon = resolve(CouponRepository::class)->where('label', $DTO->label)->first();

        if (! $coupon) {
            return AccessResponse::deny(self::ACCESS_DENY);
        }

        $DTO->coupon = $coupon;

        return parent::check($DTO);
    }
}
