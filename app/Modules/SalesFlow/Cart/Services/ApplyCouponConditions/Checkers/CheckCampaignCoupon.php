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
use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use App\Core\User\Entities\User;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Contracts\ApplyChecker;

class CheckCampaignCoupon extends ApplyChecker
{
    private const ACCESS_DENY = 'به دلیل منقضی شدن کمپین مربوطه شما نمی توانید از این کدتخفیف استفاده کنید';

    public function check(User $user, Coupon $coupon, Cart $cart): AccessResponse
    {
        if (!$this->isCampaignCoupon($coupon)) {
            return parent::check($user, $coupon, $cart);
        }

        if (!$this->isMarketingModuleActive() || !$this->isCampaignActive($coupon)) {
            return AccessResponse::deny(self::ACCESS_DENY);
        }

        return parent::check($user, $coupon, $cart);
    }

    private function isCampaignCoupon(Coupon $coupon): bool
    {
        return $coupon->ownerEntity instanceof Campaign;
    }

    private function isMarketingModuleActive(): bool
    {
        return (bool) Platform::query()
            ->where('type', '=', PlatformType::Module)
            ->where('slug', '=', 'marketing')
            ->pluck('is_active')
            ->first()
        ;
    }

    private function isCampaignActive(Coupon $coupon): bool
    {
        return $coupon->ownerEntity->is_activate;
    }
}
