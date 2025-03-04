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
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\CheckApplyCouponDTO;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Contracts\ApplyChecker;

class CheckCouponNotExpired extends ApplyChecker
{
    private const ACCESS_DENY = 'کد تخفیف %s تا تاریخ %s معتبر بوده و متاسفانه دیگر قابل استفاده نیست.';

    public function check(CheckApplyCouponDTO $DTO): AccessResponse
    {
        if ($this->isExpired($DTO->coupon)) {
            return AccessResponse::deny(sprintf(self::ACCESS_DENY, $DTO->coupon->label, verta($DTO->coupon->expires_at)->format('Y-m-d')));
        }

        return parent::check($DTO);
    }

    private function isExpired(Coupon $coupon): bool
    {
        return null !== $coupon->expires_at && $coupon->expires_at <= now();
    }
}
