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

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Events\CartItemDeleted;
use App\Modules\SalesFlow\Cart\Events\CartPaid;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;

class RemovePaidItemAfterCartPaid
{
    public function __construct(
        private readonly CartRepository $cartRepository
    ) {
    }

    public function handle(CartPaid $event): void
    {
        $cart     = $event->cart;
        $sameCart = $this->findSameCart($cart);
        if (null === $sameCart) {
            return;
        }
        $cart->load('items');
        foreach ($sameCart->items()->get() as $sameCartItem) {
            if (null === $cart->items
                ->where('entity_type', '=', $sameCartItem->entity_type)
                ->where('entity_id', '=', $sameCartItem->entity_id)
                ->first()) {
                continue;
            }

            $sameCartItem->delete();
            event(new CartItemDeleted($sameCartItem, $sameCart, UserService::user()));
        }
    }

    private function findSameCart(Cart $cart): ?Cart
    {
        return $this->cartRepository
            ->where('user_id', $cart->user_id)
            ->whereIn('status', [CartStatus::DRAFT, CartStatus::PENDING])
            ->first()
        ;
    }
}
