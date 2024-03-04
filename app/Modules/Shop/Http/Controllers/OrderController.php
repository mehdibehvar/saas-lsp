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

namespace App\Modules\Shop\Http\Controllers;

use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Shop\Entities\Order;
use App\Modules\Shop\Http\Filters\OrderFilter;
use App\Modules\Shop\Http\Resources\OrderResourceTransformer;
use App\Modules\Shop\Validators\UpdateTrackingCodeValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OrderController extends Controller
{
    public function list(Request $request)
    {
        $orders = (new OrderFilter())
            ->select()
            ->search($request->get('s'))
            ->with([
                'user',
                'cart.items.entity',
                'cart.items.coupon',
                'cart.coupon',
                'payment.gateway',
                'status',
            ])
            ->byPaymentStatus($request)
            ->byCustomStatus($request)
            ->byProductIds($request)
            ->whereNotIn('id', $request->get('nti'))
            ->orderByDesc('updated_at')
            ->paginate()
        ;
        $statuses = CustomStatus::query()->where('entity_type', 'shop_orders')->get();
        $orders   = OrderResourceTransformer::collection($request, $orders);

        return WebResponse::view('modules.shop.order.list', compact('orders', 'statuses'));
    }

    public function update(Order $order, Request $request)
    {
        $order->current_status_id      = $request->current_status_id;
        $order->shipment_tracking_code = $request->shipment_tracking_code;

        if ($order->isDirty('current_status_id')) {
            $status       = $order->status;
            $statusLogs   = $order->status_logs ?? [];
            $statusLogs[] = [
                'id'      => $status->id,
                'value'   => $status->name_fa,
                'comment' => $request->get('comment'),
            ];
            $order->status_logs = collect($statusLogs)->unique('id')->toArray();
        }
        $order->save();

        return JsonResponse::success('با موفقیت به روز شد.');
    }

    public function updateTrackingCode(Order $order, Request $request)
    {
        $validator = UpdateTrackingCodeValidator::validateOrFail($request->all());
        $order->update($validator->validated());

        return JsonResponse::success('با موفقیت به روز شد.');
    }
}
