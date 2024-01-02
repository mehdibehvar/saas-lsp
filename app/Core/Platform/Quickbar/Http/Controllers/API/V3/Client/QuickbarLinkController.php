<?php

namespace App\Core\Platform\Quickbar\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Core\Platform\Quickbar\Repositories\QuickbarLinkRepository;
use App\Core\Platform\Quickbar\Http\Transformers\V3\Client\QuickbarLinkTransformer;
use App\Core\Platform\Quickbar\Http\Requests\V3\Client\QuickbarLinkStoreRequest;
use App\Core\Platform\Quickbar\Http\Requests\V3\Client\QuickbarLinkUpdateRequest;
use Illuminate\Http\JsonResponse;

class QuickbarLinkController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(QuickbarLinkRepository::class), resolve(QuickbarLinkTransformer::class));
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

    public function store(QuickbarLinkStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, QuickbarLinkUpdateRequest $request): JsonResponse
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
