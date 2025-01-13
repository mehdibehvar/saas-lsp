<?php

namespace App\Core\Notify\Http\Controllers\API\V3\Admin;

use App\Core\Notify\Http\Requests\V3\Admin\PredefinedMessageStoreRequest;
use App\Core\Notify\Http\Requests\V3\Admin\PredefinedMessageUpdateRequest;
use App\Core\Notify\Http\Transformers\V3\Admin\PredefinedMessageTransformer;
use App\Core\Notify\Repositories\PredefinedMessageRepository;
use App\Http\Controllers\BaseAdminAPIController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class PredefinedMessageController extends BaseAdminAPIController
{
    public function __construct()
    {
        parent::__construct(
            resolve(PredefinedMessageRepository::class),
            resolve(PredefinedMessageTransformer::class)
        );
    }

    public function store(PredefinedMessageStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create(
            array_merge(
                $request->validated(),
                ['created_by' => $request->user()->id],
            )
        );

        return $this->response->success(
            $this->transformer->transformOne($model)->toArray()
        );
    }

    public function update(int $id, PredefinedMessageUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update(
            $request->validated(), $id
        );

        return $this->response->success(
            $this->transformer->transformOne($model)->toArray()
        );
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success();
    }
}
