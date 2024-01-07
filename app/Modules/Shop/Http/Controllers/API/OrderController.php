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

namespace App\Modules\Shop\Http\Controllers\API;

use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\CustomStatus\Enums\CustomStatusEntity;
use App\Core\CustomStatus\Enums\CustomStatusPosition;
use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\Shop\Http\Filters\OrderFilter;
use App\Modules\Shop\Http\Resources\Api\V1\OrderResource;
use App\Modules\Shop\Validators\API\V1\CreateOrderValidator;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function list(Request $request)
    {
        $apiDTO       = APIDTO::fromRequest($request);
        $ordersFilter = (new OrderFilter());
        $ordersFilter->byPaymentStatus($request);
        $ordersFilter->where('user_id', '=', auth()->id());

        $orders = $apiDTO->filterInstance($ordersFilter);
        $orders->orderBy('id', $request->get('order_by', 'desc'));

        return JsonResponse::success('', OrderResource::collection($orders->get()));
    }

    public function find(Request $request, $orderId)
    {
        $apiDTO = APIDTO::fromRequest($request);

        $orderFilter = new OrderFilter();
        $order       = $orderFilter
            ->with($apiDTO->getWith())
            ->cloneQuery()
            ->where('user_id', '=', auth()->id())
            ->orWhere('id', $orderId)
            ->first()
        ;

        if (null === $order) {
            return JsonResponse::notFound('');
        }

        return JsonResponse::success('', OrderResource::make($order));
    }

    public function create(Request $request)
    {
        $storeOrderValidator = CreateOrderValidator::fromRequest($request->all());

        if ($storeOrderValidator->hasErrors() || $storeOrderValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($storeOrderValidator->errorsForApi()[0]);
        }

        $customStatus = CustomStatus::query()
            ->where('entity_type', CustomStatusEntity::ShopOrders->value)
            ->where('position', CustomStatusPosition::Start->value)
            ->first()
        ;

        auth()->user()->shopOrders()->create(array_merge($storeOrderValidator->validated(), [
            'current_status_id' => null === $customStatus ? null : $customStatus->id,
        ]));

        return JsonResponse::success('سفارش با موفقیت ذخیره شد.');
    }
}
