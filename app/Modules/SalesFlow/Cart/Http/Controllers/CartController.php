<?php

namespace App\Modules\SalesFlow\Cart\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Events\CartCreated;
use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Http\Filters\CartFilter;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController
{
    public function list(Request $request)
    {
        $query = Cart::query()
            ->with([
                       'items', 'items.coupon', 'items.entity', 'user',
                       'payments', 'payments.gateway', 'coupon',
                   ]);
        $carts = (new CartFilter($query))
            ->search($request->get('s'))
            ->user($request->get('user'))
            ->status($request->get('status'))
            ->orderBy('created_at', 'DESC')
            ->paginate($request->get('p') ?? config('pagination.default_per_page'));

        return WebResponse::view('modules.salesflow.cart.list', compact('carts'));
    }

    public function delete(Cart $cart)
    {
        $cart->delete();

        return JsonResponse::success('سبد خرید با موفقیت حذف شد.');
    }

    public function add()
    {
        $products = Product::query()
            ->pluck('title', 'id')->toArray();
        $chapters = ProductItem::query()
            ->where('type', '=', ProductItemType::Chapter->value)
            ->pluck('title', 'id')->toArray();

        return WebResponse::view('modules.salesflow.cart.form', compact('products', 'chapters'));
    }

    public function edit(Cart $cart)
    {
        return WebResponse::view('modules.salesflow.cart.form', compact('cart'));
    }

    public function createOrUpdate(Request $request, Cart $cart)
    {
        $data = $request->only(['product', 'coupon']);
        DB::beginTransaction();

        try {
            $coupon = Coupon::query()->find($data['coupon'] ?? null);
            $product = Product::query()->find($data['product']);

            if (! $product) {
                return JsonResponse::error('محصولی یافت نشد.');
            }
            $user = User::query()->inRandomOrder()->first();
            $cart->user_id = $user->id;
            $cart->coupon_id = $coupon->id ?? null;
            $cart->ip = $request->ip();
            $cart->status = CartStatus::DRAFT;
            $cart->save();

            $item = CartItem::newItem($cart, $product, $coupon, rand(1, 3));
            event(new AddedItemToCart($cart, $item, $user));
            event(new CartCreated($cart, $user));
        } catch (Exception $e) {
            DB::rollBack();
        }
        DB::commit();

        return JsonResponse::success('اضافه شد.');
    }

    public function addItem(Cart $cart)
    {
        $product = Product::query()
            ->inRandomOrder()
            ->first();

        if (! $product) {
            return JsonResponse::error('محصولی یافت نشد.');
        }

        DB::beginTransaction();
        try {
            $item = $cart->findItem($product);
            if ($item) {
                ++$item->quantity;
                $item->save();
            } else {
                $item = CartItem::newItem($cart, $product, $cart->coupon, rand(1, 3));
            }
            event(new AddedItemToCart($cart, $item, UserService::user()));
        } catch (Exception $e) {
            DB::rollBack();
        }
        DB::commit();

        return JsonResponse::success('اضافه شد.');
    }
}
