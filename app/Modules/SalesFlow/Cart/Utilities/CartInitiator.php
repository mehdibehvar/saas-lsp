<?php

namespace App\Modules\SalesFlow\Cart\Utilities;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartSourceDevice;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Events\CartCreated;
use App\Modules\SalesFlow\Utilities\RequestUserAgent;

class CartInitiator
{
    public static function init(User $user, ?string $userIp): Cart
    {
        $cart = Cart::query()
            ->where('user_id', '=', $user->id)
            ->whereIn('status', [CartStatus::DRAFT, CartStatus::PENDING])
            ->first();

        if (null === $cart) {
            $cart = self::createCart($user, $userIp);
            event(new CartCreated($cart, $user));
        }

        return $cart;
    }

    public static function createCart(User $user, ?string $userIp): Cart
    {
        $cart = new Cart;
        $cart->user_id = $user->id;
        $cart->ip = $userIp;
        $cart->status = CartStatus::DRAFT;
        $cart->source_device = RequestUserAgent::isMobile() ? CartSourceDevice::APP : CartSourceDevice::WEB;
        $cart->save();

        return $cart;
    }
}
