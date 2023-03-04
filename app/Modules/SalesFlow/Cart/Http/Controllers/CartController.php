<?php

namespace App\Modules\SalesFlow\Cart\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Http\Filters\CartFilter;
use Illuminate\Http\Request;

class CartController
{
    public function list(Request $request)
    {
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $carts = (new CartFilter)
            ->search($request->get('s'))
            ->user($request->get('user'))
            ->status($request->get('status'))
            ->orderBy('created_at', 'DESC')
            ->paginate($paginatePerPage);

        return WebResponse::appView('module.salesflow.cart.list', compact('carts'));
    }

    public function delete(Cart $cart)
    {
        $cart->delete();

        return JsonResponse::success('سبد خرید با موفقیت حذف شد.');
    }
}
