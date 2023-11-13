<?php

namespace App\Modules\Shop\Http\Controllers;

use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Shop\Entities\Order;
use App\Modules\Shop\Http\Filters\OrderFilter;
use App\Modules\Shop\Http\Resources\OrderResourceTransformer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OrderController extends Controller
{
    public function list(Request $request)
    {
        $orders = (new OrderFilter)
            ->select(['*'])
            ->search($request->get('s'))
            ->byPaymentStatus($request)
            ->whereNotIn('id', $request->get('nti'))
            ->with([
                'user',
                'cart.items.entity',
                'cart.items.coupon',
                'cart.coupon',
                'payment.gateway',
                'status',
            ])
            ->latest()
            ->paginate();

        $statuses = CustomStatus::query()->where('entity_type', 'shop_orders')->get();

        $orders = OrderResourceTransformer::collection($request, $orders);

        return WebResponse::view('modules.shop.order.list', compact('orders', 'statuses'));
    }

    public function update(Order $order, Request $request)
    {
        $order->update([
            'current_status_id' => $request->current_status_id,
            'shipment_tracking_code' => $request->shipment_tracking_code,
        ]);
        return JsonResponse::success('با موفقیت به روز شد.');
    }
}
