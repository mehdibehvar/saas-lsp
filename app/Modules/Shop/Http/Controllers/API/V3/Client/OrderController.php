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

namespace App\Modules\Shop\Http\Controllers\API\V3\Client;

use App\Core\CustomStatus\Criteria\CustomStatus\ShopOrderStartCriteria;
use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\CustomStatus\Enums\CustomStatusEntity;
use App\Core\CustomStatus\Enums\CustomStatusPosition;
use App\Core\CustomStatus\Repositories\CustomStatusRepository;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\Shop\Criteria\Order\AuthUserOrderCriteria;
use App\Modules\Shop\Http\Requests\API\V3\Client\StoreOrderRequest;
use App\Modules\Shop\Http\Transformers\V3\Client\OrderTransformer;
use App\Modules\Shop\Repositories\OrderRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends BaseClientAPIController
{

    public function __construct(private CustomStatusRepository $customStatusRepository)
    {
        parent::__construct(resolve(OrderRepository::class), resolve(OrderTransformer::class));
    }

    public function index(Request $request): JsonResponse
    {
        $this->repository->pushCriteria(AuthUserOrderCriteria::class);

        return parent::index($request);
    }

    public function show(int $itemId, Request $request): JsonResponse
    {
        $this->repository->pushCriteria(AuthUserOrderCriteria::class);

        return parent::show($itemId, $request);
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $data = $request->validated();
        $this->customStatusRepository->pushCriteria(ShopOrderStartCriteria::class);

        $data['custom_status_id'] = $this->customStatusRepository->first()?->id;
        $data['user_id'] = auth()->id();

        $model = $this->repository->create($data);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }
}
