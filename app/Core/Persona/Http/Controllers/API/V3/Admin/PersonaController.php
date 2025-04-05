<?php

namespace App\Core\Persona\Http\Controllers\API\V3\Admin;

use App\Http\Controllers\BaseAdminAPIController;
use App\Core\Persona\Repositories\PersonaRepository;
use App\Core\Persona\Http\Transformers\V3\Admin\PersonaTransformer;
use App\Core\Persona\Http\Requests\V3\Admin\PersonaStoreRequest;
use App\Core\Persona\Http\Requests\V3\Admin\PersonaUpdateRequest;
use Illuminate\Http\JsonResponse;

class PersonaController extends BaseAdminAPIController
{
    public function __construct()
    {
        parent::__construct(
            resolve(PersonaRepository::class),
            resolve(PersonaTransformer::class)
        );
    }

    public function store(PersonaStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, PersonaUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success();
    }
}
