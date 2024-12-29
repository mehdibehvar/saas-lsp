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
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Contracts\ApplyChecker;
use Illuminate\Database\Eloquent\Collection;

class CheckCouponEntitiesApplicable extends ApplyChecker
{
    private const ACCESS_DENY = 'این کدتخفیف برای این %s قابل استفاده نیست';

    public function check(User $user, Coupon $coupon, Cart $cart): AccessResponse
    {
        if (!$this->isCouponApplicableToEntities($coupon, $cart)) {
            return AccessResponse::deny(
                sprintf(self::ACCESS_DENY, $cart->items->count() > 1 ? 'محصولات' : 'محصول')
            );
        }

        return parent::check($user, $coupon, $cart);
    }

    private function isCouponApplicableToEntities(Coupon $coupon, Cart $cart): bool
    {
        $couponEntities = $coupon
            ->couponEntities()
            ->where('entity_type', '!=', (new User())->getMorphClass())
            ->get()
        ;

        if ($couponEntities->isEmpty()) {
            return true;
        }

        foreach ($couponEntities->groupBy('entity_type') as $entityType => $entities) {
            if (!$this->existsCartItem($cart, $entityType, $entities)) {
                return false;
            }
        }

        return true;
    }

    private function existsCartItem(Cart $cart, string $entityType, Collection $entities): bool
    {
        return CartItem::query()
            ->where('cart_id', '=', $cart->id)
            ->where('entity_type', $entityType)
            ->whereIn('entity_id', $entities->pluck('entity_id')->toArray())
            ->exists()
        ;
    }
}
