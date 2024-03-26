<?php

namespace App\Modules\SalesFlow\Payment\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\SalesFlow\Payment\Criteria\Gateway\ActiveGatewayCriteria;
use App\Modules\SalesFlow\Payment\Http\Requests\V3\Client\GatewayStoreRequest;
use App\Modules\SalesFlow\Payment\Http\Requests\V3\Client\GatewayUpdateRequest;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client\GatewayTransformer;
use App\Modules\SalesFlow\Payment\Repositories\GatewayRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GatewayController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(GatewayRepository::class), resolve(GatewayTransformer::class));
    }

    public function index(Request $request): JsonResponse
    {
        $this->repository->pushCriteria(ActiveGatewayCriteria::class);

        return parent::index($request);
    }

    /* // in base controller we have keyValList method
       // If you want to overwrite keyValList method un-comment it:
    public function keyValList(string $field, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::keyValList($field, $request);
    }
    */

    public function show(int $id, Request $request): JsonResponse
    {
        $this->repository->pushCriteria(ActiveGatewayCriteria::class);

        return parent::show($id, $request);
    }

    public function store(GatewayStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, GatewayUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success();
    }

    /* // in base controller we have signal method
       // If you want to overwrite signal method un-comment it:
    public function signal(int $id, string $type): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::signal($id, $type);
    }
    */
}
