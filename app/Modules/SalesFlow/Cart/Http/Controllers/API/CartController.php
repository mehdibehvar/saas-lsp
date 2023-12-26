<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Cart\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\SalesFlow\Cart\Entities\Additive;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Events\CartItemDeleted;
use App\Modules\SalesFlow\Cart\Http\Filters\CartFilter;
use App\Modules\SalesFlow\Cart\Http\Resources\API\V1\CartScreenResource;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplier;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplierException;
use App\Modules\SalesFlow\Cart\Utilities\CartInitiator;
use App\Modules\SalesFlow\Cart\Validators\AddToCartValidator;
use App\Modules\SalesFlow\Cart\Validators\CartValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CartController extends Controller
{
    public function screen(Request $request)
    {
        $cartValidator = CartValidator::fromRequest($request->all());
        if ($cartValidator->hasErrors() or $cartValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($cartValidator->errorsForApi()[0]);
        }

        $cart = (new CartFilter(Cart::query()))
            ->where('user_id', '=', UserService::userId())
            ->whereIn('status', [CartStatus::DRAFT, CartStatus::PENDING])
            ->with($cartValidator->getWith())
            ->firstOrFail();

        $data = (new CartScreenResource($cart));

        return JsonResponse::success('', $data);
    }

    public function addItem(Request $request)
    {
        $validator = AddToCartValidator::fromRequest($request->all());
        if ($validator->hasErrors() or $validator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        $user = UserService::user();
        $entity = EntitiesMap::getEntity($request->get('entity_type'), $request->get('entity_id'));

        $response = Gate::inspect('add', [Cart::class, $entity]);
        if ($response->denied()) {
            return JsonResponse::unprocessableEntity($response->message());
        }
        $variant = EntitiesMap::getEntity($request->get('variant_type'), $request->get('variant_id'));

        $cart = CartInitiator::init($user, $request->ip());
        $cartItem = CartItem::newItem($cart, $entity, null, $variant, $request->get('quantity', 1));
        if ($request->filled('additive')) {
            Additive::query()->updateOrCreate([
                'cart_item_id' => $cartItem->id,
            ], [
                'data' => $request->get('additive'),
            ]);
        }

        if ($request->filled('coupon')) {
            try {
                (new CouponApplier($cart, $request->get('coupon'), UserService::user()))->apply();
            } catch (CouponApplierException $e) {
                return JsonResponse::unprocessableEntity($e->getMessage());
            }
        }

        event(new AddedItemToCart($cart, $cartItem, $user));

        return JsonResponse::success(
            'آیتم مورد نظر به سبد افزوده شد.',
            [
                'cart_id' => $cart->getKey(),
                'cart_item' => $cartItem->getKey(),
            ]
        );
    }

    public function deleteItem(CartItem $cartItem)
    {
        $cartItem->delete();
        event(new CartItemDeleted($cartItem, $cartItem->cart, UserService::user()));

        return JsonResponse::success('آیتم مورد نظر حذف شد.');
    }
}
