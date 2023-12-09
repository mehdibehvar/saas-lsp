<?php

namespace App\Modules\LMS\Enrollment\Listeners;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\LMS\Product\Entities\Product;


class HandleCartAfterEnrollmentRegistration
{
    public function handle($event)
    {
        $product = Product::query()->find($event->enrollment->entity_id);
        $user = $event->enrollment->user;

        if (!$product) {
            return JsonResponse::error('محصولی یافت نشد.');
        }

        // $cart = Cart::create([
        //     'user_id' => $user->id,
        //     'ip' => $event->ip,
        //     'status' => CartStatus::PAID,
        // ]);

        // $item = CartItem::newItem($cart, $product);
        // event(new CartCreated($cart, $user));
        // event(new AddedItemToCart($cart, $item, $user));


        // $cart = Cart::find($cart->id);
        // event(new SalesFlowCompleted($cart, $user));
    }
}
