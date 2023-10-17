<?php

namespace App\Modules\SalesFlow\Cart\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Events\CartItemDeleted;
use App\Modules\SalesFlow\Cart\Validators\AddToCartValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CartController extends Controller
{
    public function screen()
    {
        /* @var Cart $cart */
        $cart = Cart::query()
            ->with('coupon')
            ->where('user_id', '=', UserService::userId())
            ->whereIn('status', [CartStatus::DRAFT->value, CartStatus::PENDING->value, CartStatus::FAILED->value])
            ->orderByDesc('created_at')
            ->first();

        if (! $cart) {
            return JsonResponse::success('');
        }

        $items = CartItem::query()
            ->with(['coupon'])
            ->where('cart_id', '=', $cart->id)
            ->get();

        $items->where('entity_type', '=', 'lms_products')
            ->load(['entity' => function ($query) {
                $query->select('id', 'slug', 'title', 'price', 'meta')
                    ->withCount([
                        'items' => function ($query) {
                            $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                                ->whereNotNull('published_at');
                        }
                    ]);
            }]);

        $items->where('entity_type', '=', 'hlms_courses')
            ->load('entity:id,slug,name_fa,name_en,description,price');

        $items->where('entity_type', '=', 'shop_products')
            ->load('entity.images.attachment', 'variant');

        // TODO: add Shop product to cart

        $data = array_merge($cart->toArray(), ['items' => $items->toArray()]);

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

        $cart = Cart::init($user, $request->ip());
        $cartItem = CartItem::newItem($cart, $entity, null, $variant, $request->get('quantity', 1));
        event(new AddedItemToCart($cart, $cartItem, $user));

        return JsonResponse::success(
            'آیتم مورد نظر به سبد افزوده شد.',
            ['cart_id' => $cart->getKey(), 'cart_item' => $cartItem->getKey()]
        );
    }

    public function deleteItem(CartItem $cartItem)
    {
        $cartItem->delete();
        event(new CartItemDeleted($cartItem, $cartItem->cart, UserService::user()));

        return JsonResponse::success('آیتم مورد نظر حذف شد.');
    }
}
