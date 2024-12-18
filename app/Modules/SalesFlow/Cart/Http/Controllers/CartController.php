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

namespace App\Modules\SalesFlow\Cart\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Cart\Http\Filters\CartFilter;
use App\Modules\SalesFlow\Cart\Http\Resources\CartResourceTransformer;
use Illuminate\Http\Request;

class CartController
{
    public function list(Request $request)
    {
        $query = Cart::query()
            ->with([
                'coupon' => fn ($query) => $query->withTrashed(),
                'items' => fn ($query) => $query->with([
                    'entity' => fn ($query) => $query->withTrashed(),
                    'coupon' => fn ($query) => $query->withTrashed(),
                ]),
                'user' => fn ($query) => $query->withCount(['enrollments', 'shopOrders']),
                'payments',
                'payments.gateway',
            ])
        ;
        $carts = (new CartFilter($query))
            ->search($request->get('s'))
            ->type([CartType::CART])
            ->user($request->get('user'))
            ->status($request->get('status'))
            ->orderByDesc('updated_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        $carts = CartResourceTransformer::collection($request, $carts);

        return WebResponse::view('modules.salesflow.cart.list', compact('carts'));
    }

    public function delete(Cart $cart)
    {
        $cart->delete();

        return JsonResponse::success('سبد خرید با موفقیت حذف شد.');
    }
}
