<?php

namespace App\Core\Platform\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Core\Platform\Repositories\ThemeRepository;
use App\Core\Platform\Http\Transformers\V3\Client\ThemeTransformer;
use App\Core\Platform\Http\Requests\V3\Client\ThemeStoreRequest;
use App\Core\Platform\Http\Requests\V3\Client\ThemeUpdateRequest;
use Illuminate\Http\JsonResponse;

class ThemeController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(ThemeRepository::class), resolve(ThemeTransformer::class));
    }

    /* // in base controller we have index method
       // If you want to overwrite index method un-comment it:
    public function index(Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::index($request);
    }
    */

    /* // in base controller we have keyValList method
       // If you want to overwrite keyValList method un-comment it:
    public function keyValList(string $field, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::keyValList($field, $request);
    }
    */

    /* // in base controller we have show method
       // If you want to overwrite show method un-comment it:
    public function show(int $id, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::show($id, $request);
    }
    */

    public function store(ThemeStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, ThemeUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success();
    }

    public  function current():JsonResponse
    {
        $model = $this->repository->where('is_current', true)->first();
        return $this->response->success($this->transformer->transformOne($model)->toArray());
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
