<?php

namespace App\Modules\LMS\Enrollment\Listeners;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Events\CartCreated;
use App\Modules\SalesFlow\Cart\Events\CartPaid;
use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;

class HandleCartAfterEnrollmentRegistration
{
    public function handle($event)
    {
        $product = Product::query()->find($event->enrollment->entity_id);
        $user = $event->enrollment->user;

        if (!$product) {
            return JsonResponse::error('محصولی یافت نشد.');
        }

        $cart = new Cart();
        $cart->user_id = $user->id;
        $cart->ip = $event->ip;
        $cart->status = CartStatus::PAID;
        $cart->save();

        $item = CartItem::newItem($cart, $product);
        event(new CartCreated($cart, $user));
        event(new AddedItemToCart($cart, $item, $user));
        event(new SalesFlowCompleted($cart, $user));
    }
}
