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
use App\Core\CustomStatus\Repositories\CustomStatusRepository;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Shop\Entities\Order;
use App\Modules\Shop\Entities\OrderLog;
use App\Modules\Shop\Enums\OrderLogType;
use App\Modules\Shop\Http\Filters\OrderFilter;
use App\Modules\Shop\Http\Resources\OrderResourceTransformer;
use App\Modules\Shop\Repositories\OrderLogRepository;
use App\Modules\Shop\Repositories\OrderRepository;
use App\Modules\Shop\Validators\CreateOrderLogValidator;
use App\Modules\Shop\Validators\UpdateTrackingCodeValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OrderController extends Controller
{

    public function __construct(private OrderLogRepository $orderLogRepository)
    {}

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

    public function show(Order $order, Request $request)
    {
        $statuses = CustomStatus::query()->where('entity_type', 'shop_orders')->get();
        $order    = OrderResourceTransformer::make($request, $order);

        return WebResponse::view('modules.shop.order.show', compact('order', 'statuses'));
    }

    public function update(Order $order, Request $request)
    {
        $order->current_status_id      = $request->current_status_id;
        $order->shipment_tracking_code = $request->shipment_tracking_code;

        if ($order->isDirty('current_status_id')) {
            $status = $order->status;
            $order->logs()->create([
                'creator_id'         => auth()->id(),
                'previous_status_id' => $order->logs()->latest()->first()->id ?? null,
                'current_status_id'  => $status->id,
                'comment'            => $request->get('comment'),
                'show_to_user'       => true,
            ]);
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

    public function storeLog(Order $order, Request $request)
    {
        $validator = CreateOrderLogValidator::validateOrFail($request->all());

        $this->orderLogRepository->create([
            'creator_id'   => auth()->id(),
            'order_id'     => $order->id,
            'type'         => OrderLogType::Note->value,
            'comment'      => $validator->get('comment'),
            'show_to_user' => $validator->get('show_to_user'),
        ]);

        return JsonResponse::success('با موفقیت یادداشت اضافه شد.');
    }
}
