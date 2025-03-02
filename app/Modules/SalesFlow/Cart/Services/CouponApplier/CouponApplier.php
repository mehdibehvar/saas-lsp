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

namespace App\Modules\SalesFlow\Cart\Services\CouponApplier;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Events\CouponApplied;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\CheckApplyCoupon;

class CouponApplier
{
    public function __construct(
        private readonly Cart $cart,
        private readonly string $couponLabel,
        private readonly User $user,
    ) {
    }

    /**
     * @throws CouponApplierException
     */
    public function apply(): Coupon
    {
        /** @var Coupon $coupon */
        $coupon = Coupon::query()
            ->where('label', '=', $this->couponLabel)
            ->first()
        ;

        if (!$coupon) {
            throw CouponApplierException::couponDoesNotExist();
        }

        $response = CheckApplyCoupon::checkByCart($this->user, $coupon, $this->cart->load('items.entity'));
        if ($response->denied()) {
            throw CouponApplierException::customMessage($response->message());
        }

        // Remove coupon on current cart and cart items.
        $this->resetCart();

        $couponEntityExists = $coupon
            ->couponEntities()
            ->where('entity_type', '!=', (new User())->getMorphClass())
            ->exists()
        ;

        if (!$coupon->apply_separately_to_all && !$couponEntityExists) {
            $this->cart->coupon_id = $coupon->id;
            $this->cart->save();
        } elseif ($couponEntityExists) {
            $entities = $coupon
                ->couponEntities()
                ->where('entity_type', '!=', (new User())->getMorphClass())
                ->get()
            ;
            foreach ($entities as $entity) {
                $this->cart->items()
                    ->where('entity_type', '=', $entity->entity_type)
                    ->whereIn('entity_id', [$entity->entity_id])
                    ->update([
                        'coupon_id' => $coupon->id,
                    ])
                ;
            }
        } else {
            $this->cart->items()->update([
                'coupon_id' => $coupon->id,
            ]);
        }

        event(new CouponApplied($coupon, $this->cart, $this->user));

        return $coupon;
    }

    public function resetCart(): bool
    {
        $this->cart->coupon_id = null;
        $this->cart->save();
        $this->cart->items()->update([
            'coupon_id' => null,
        ]);

        return true;
    }
}
