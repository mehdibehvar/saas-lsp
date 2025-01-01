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

namespace App\Modules\SalesFlow\Cart\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Cart\Events\CartItemDeleted;
use App\Modules\SalesFlow\Cart\Http\Filters\CartFilter;
use App\Modules\SalesFlow\Cart\Http\Resources\API\V1\CartScreenResource;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartBuilder;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartData;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\Exceptions\CartBuilderExceptions;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplierException;
use App\Modules\SalesFlow\Cart\Validators\AddToCartValidator;
use App\Modules\SalesFlow\Cart\Validators\CartValidator;
use App\Services\EntitiesMapService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function screen(Request $request)
    {
        $cartValidator = CartValidator::fromRequest($request->all());
        if ($cartValidator->hasErrors() || $cartValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($cartValidator->errorsForApi()[0]);
        }

        $cart = (new CartFilter(Cart::query()))
            ->where('user_id', '=', Auth::id())
            ->where('type', '=', CartType::CART)
            ->where('hidden', '=', false)
            ->whereIn('status', [CartStatus::DRAFT, CartStatus::PENDING])
            ->with($cartValidator->getWith())
            ->firstOrFail()
        ;

        $data = (new CartScreenResource($cart));

        return JsonResponse::success('', $data);
    }

    public function addItem(Request $request)
    {
        $validator = AddToCartValidator::validateOrFail($request->all());
        $user      = Auth::user();
        $entity    = EntitiesMapService::getEntity($validator->get('entity_type'), $validator->get('entity_id'));
        $variant   = EntitiesMapService::getEntity($validator->get('variant_type'), $validator->get('variant_id'));
        $cartData  = (new CartData($entity, $user, $request->ip()))
            ->setQuantity($validator->get('quantity', 1))
            ->setCouponLabel($validator->get('coupon'))
            ->setVariant($variant)
            ->setAdditive($validator->get('additive'))
        ;

        DB::beginTransaction();

        try {
            $response = resolve(CartBuilder::class, compact('cartData'))->build();
            DB::commit();
        } catch (CartBuilderExceptions|CouponApplierException $e) {
            DB::rollBack();

            return JsonResponse::unprocessableEntity($e->getMessage());
        }

        return JsonResponse::success(
            'آیتم مورد نظر به سبد افزوده شد.',
            [
                'cart_id'   => $response->getCart()->getKey(),
                'cart_item' => $response->getCartItem()->getKey(),
            ]
        );
    }

    public function deleteItem(CartItem $cartItem)
    {
        $cartItem->delete();
        event(new CartItemDeleted($cartItem, $cartItem->cart, Auth::user()));

        return JsonResponse::success('آیتم مورد نظر حذف شد.');
    }
}
