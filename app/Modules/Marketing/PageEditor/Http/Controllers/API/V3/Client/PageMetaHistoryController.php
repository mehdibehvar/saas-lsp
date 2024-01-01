<?php

namespace App\Modules\Marketing\PageEditor\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\Marketing\PageEditor\Repositories\PageMetaHistoryRepository;
use App\Modules\Marketing\PageEditor\Http\Transformers\V3\Client\PageMetaHistoryTransformer;
use App\Modules\Marketing\PageEditor\Http\Requests\V3\Client\PageMetaHistoryStoreRequest;
use App\Modules\Marketing\PageEditor\Http\Requests\V3\Client\PageMetaHistoryUpdateRequest;
use Illuminate\Http\JsonResponse;

class PageMetaHistoryController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(PageMetaHistoryRepository::class), resolve(PageMetaHistoryTransformer::class));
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

    public function store(PageMetaHistoryStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, PageMetaHistoryUpdateRequest $request): JsonResponse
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
