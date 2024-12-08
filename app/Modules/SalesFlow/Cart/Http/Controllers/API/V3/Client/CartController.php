<?php

namespace App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartTransformer;
use App\Modules\SalesFlow\Cart\Http\Requests\V3\Client\CartStoreRequest;
use App\Modules\SalesFlow\Cart\Http\Requests\V3\Client\CartUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(CartRepository::class), resolve(CartTransformer::class));
    }


    public function index(Request $request): JsonResponse
    {
        $this->repository->where("user_id", Auth::user()->id);
        return parent::index(request: $request);
    }

    /* // in base controller we have keyValList method
       // If you want to overwrite keyValList method un-comment it:
    public function keyValList(string $field, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::keyValList($field, $request);
    }
    */


    public function show(int|string $identifier, Request $request, ?string $field = 'id'): JsonResponse
    {
      $this->repository->where("user_id", Auth::user()->id);
      return parent::show(identifier: $identifier, request: $request, field: $field);
    }

    public function store(CartStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, CartUpdateRequest $request): JsonResponse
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
