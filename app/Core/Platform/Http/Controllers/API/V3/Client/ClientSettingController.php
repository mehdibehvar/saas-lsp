<?php

namespace App\Core\Platform\Http\Controllers\API\V3\Client;

use App\Core\Platform\Http\Requests\V3\Client\ClientSettingStoreRequest;
use App\Core\Platform\Http\Requests\V3\Client\ClientSettingUpdateRequest;
use App\Core\Platform\Http\Transformers\V3\Client\ClientSettingTransformer;
use App\Core\Platform\Repositories\ClientSettingRepository;
use App\Http\Controllers\BaseAdminAPIController;
use Illuminate\Http\JsonResponse;
use Prettus\Repository\Exceptions\RepositoryException;
use Prettus\Validator\Exceptions\ValidatorException;

class ClientSettingController extends BaseAdminAPIController
{
    public function __construct()
    {
        parent::__construct(
            resolve(name: ClientSettingRepository::class),
            resolve(name: ClientSettingTransformer::class)
        );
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

    /**
     * @throws RepositoryException
     * @throws ValidatorException
     */
    public function store(ClientSettingStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    /**
     * @throws RepositoryException
     * @throws ValidatorException
     */
    public function update(int $id, ClientSettingUpdateRequest $request): JsonResponse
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