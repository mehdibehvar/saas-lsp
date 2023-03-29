<?php

namespace App\Modules\SalesFlow\Cart\Http\Controllers\API;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\SalesFlow\Cart\Http\Filters\CartFilter;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function list(Request $request)
    {
        $apiDto = APIDTO::fromRequest($request);
        $carts = $apiDto->filterInstance(new CartFilter());

        if ($request->has('order_by')) {
            $carts = $carts->orderBy('id', $request->get('order_by'));
        }

        $carts = $carts->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());

        return JsonResponse::success('', ($carts?->toArray() ?? []));
    }

    public function find(Request $request, $id)
    {
        $apiDTO = APIDTO::fromRequest($request);
        $cartFilter = new CartFilter();
        $cart = $cartFilter
            ->with($apiDTO->getWith())
            ->cloneQuery()
            ->find($id);

        return JsonResponse::success('', ($cart?->toArray() ?? []));
    }
}
