<?php

namespace App\Modules\SalesFlow\Cart\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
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
use App\Modules\SalesFlow\Cart\Http\Resources\CartResourceTransformer;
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
            ->orderByDesc('updated_at')
            ->paginate($request->get('p') ?? config('pagination.default_per_page'));

        $carts = CartResourceTransformer::collection($request, $carts);

        return WebResponse::view('modules.salesflow.cart.list', compact('carts'));
    }

    public function delete(Cart $cart)
    {
        $cart->delete();

        return JsonResponse::success('سبد خرید با موفقیت حذف شد.');
    }
}
