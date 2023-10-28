<?php

namespace App\Modules\Shop\Http\Controllers\API;

use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\CustomStatus\Enums\CustomStatusEntity;
use App\Core\CustomStatus\Enums\CustomStatusPosition;
use App\Core\General\DTOs\APIDTO;
use App\Http\Controllers\Controller;
use App\Modules\Shop\Enums\ProductStatus;
use App\Modules\Shop\Http\Filters\OrderFilter;
use App\Modules\Shop\Http\Filters\ProductFilter;
use App\Modules\Shop\Http\Resources\Api\V1\OrderResource;
use App\Modules\Shop\Http\Resources\Api\V1\ProductResource;
use App\Modules\Shop\Validators\API\V1\CreateOrderValidator;
use Illuminate\Http\Request;
use App\Core\General\Services\ResponseFactory\JsonResponse;


class OrderController extends Controller
{
    public function list(Request $request)
    {
        $apiDTO = APIDTO::fromRequest($request);
        $ordersFilter = (new OrderFilter());
        $ordersFilter->byPaymentStatus($request);
        $orders = $apiDTO->filterInstance($ordersFilter);
        $orders->orderBy('id', $request->get('order_by','desc'));
        
        return JsonResponse::success('', OrderResource::collection($orders->get()));
    }

    public function find(Request $request, $id)
    {
        $apiDTO = APIDTO::fromRequest($request);

        $orderFilter = new OrderFilter();
        $order = $orderFilter
            ->with($apiDTO->getWith())
            ->cloneQuery()
            ->orWhere('id', $id)
            ->first();

        if (is_null($order)) {
            return JsonResponse::notFound('');
        }

        return JsonResponse::success('', OrderResource::make($order));
    }

    public function create(Request $request)
    {
        $storeOrderValidator = CreateOrderValidator::fromRequest($request->all());

        if ($storeOrderValidator->hasErrors() or $storeOrderValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($storeOrderValidator->errorsForApi()[0]);
        }

        $customStatus = CustomStatus::query()
            ->where('entity_type', CustomStatusEntity::ShopOrders->value)
            ->where('position', CustomStatusPosition::Start->value)
            ->first();

        auth()->user()->shopOrders()->create(array_merge($storeOrderValidator->validated(), [
            'current_status_id' => $customStatus?->id,
        ]));

        return JsonResponse::success('سفارش با موفقیت ذخیره شد.');
    }



}
