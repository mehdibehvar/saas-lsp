<?php

namespace App\Modules\Shop\Http\Controllers\API\V3\Client;

use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\CustomStatus\Enums\CustomStatusEntity;
use App\Core\CustomStatus\Enums\CustomStatusPosition;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\Shop\Http\Criteria\Order\AuthUserOrderCriteria;
use App\Modules\Shop\Http\Requests\API\V3\Client\OrderRequest;
use App\Modules\Shop\Http\Requests\API\V3\Client\StoreOrderRequest;
use App\Modules\Shop\Http\Transformers\V3\Client\OrderTransformer;
use App\Modules\Shop\Repositories\OrderRepository;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(OrderRepository::class), resolve(OrderTransformer::class));
    }

    public function index(Request $request): JsonResponse
    {
        $this->repository->pushCriteria(AuthUserOrderCriteria::class);

        return parent::index($request);
    }

    public function show(int $id, Request $request): JsonResponse
    {
        $this->repository->pushCriteria(AuthUserOrderCriteria::class);
        return parent::show($id, $request);
    }


    public function store($request): JsonResponse
    {
        $request['custom_status_id'] = CustomStatus::query()
            ->where('entity_type', CustomStatusEntity::ShopOrders->value)
            ->where('position', CustomStatusPosition::Start->value)
            ->first()?->id;
        $request['user_id'] = auth()->id();
        return parent::store(resolve(StoreOrderRequest::class));
    }
}
