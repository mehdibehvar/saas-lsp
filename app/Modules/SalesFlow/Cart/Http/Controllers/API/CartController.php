<?php

namespace App\Modules\SalesFlow\Cart\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Events\CartItemDeleted;
use App\Modules\SalesFlow\Cart\Validators\AddToCartValidator;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function screen()
    {
        $cart = Cart::query()
            ->with([
                       'items', 'coupon', 'items.coupon',
                       'items.entity:id,slug,title,price,meta',
                       'items.entity.items',
                   ])
            ->where('user_id', '=', UserService::userId())
            ->whereIn('status', [CartStatus::DRAFT->value, CartStatus::PENDING->value])
            ->orderBy('created_at', 'DESC')
            ->first();

        return JsonResponse::success('', ($cart?->toArray() ?? []));
    }

    public function addItem(Request $request)
    {
        $validator = AddToCartValidator::fromRequest($request->all());
        if ($validator->hasErrors() or $validator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        $et = base64_decode($request->get('entity_type'));
        $ei = $request->get('entity_id');
        $ip = $request->get('ip');
        $user = UserService::user();

        $cart = $this->initCart($user, $ip);
        $entity = $et::query()->find($ei);
        $cartItem = CartItem::newItem($cart, $entity);

        event(new AddedItemToCart($cart, $cartItem, $user));

        return JsonResponse::success('آیتم مورد نظر به سبد افزوده شد.');
    }

    public function deleteItem(CartItem $cartItem)
    {
        $cartItem->delete();
        event(new CartItemDeleted($cartItem, $cartItem->cart, UserService::user()));

        return JsonResponse::success('آیتم مورد نظر حذف شد.');
    }

    private function initCart($user, mixed $ip)
    {
        $cart = Cart::query()
            ->where('user_id', '=', $user->id)
            ->whereIn('status', [CartStatus::DRAFT->value, CartStatus::PENDING->value])
            ->first();

        if (! $cart) {
            $cart = new Cart;
            $cart->user_id = $user->id;
            $cart->ip = $ip;
            $cart->status = CartStatus::DRAFT;
            $cart->save();
        }

        return $cart;
    }
}
