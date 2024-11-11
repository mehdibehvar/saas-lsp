<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use App\Criteria\RequestCriteria;
use App\Http\Requests\BaseSignalRequest;
use App\Models\BaseModel;
use App\Transformers\KeyValTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BaseAPIController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));

        $collection = $this->repository->paginate($request->get('per_page'));

        return $this->response->success($this->transformer->transformMany($collection)->toArray());
    }

    public function simpleIndex(Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));

        $collection = $this->repository->simplePaginate($request->get('per_page'));

        return $this->response->success($this->transformer->transformMany($collection)->toArray());
    }

    public function keyValList(string $field, Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));

        $collection = $this->repository->simplePaginate($request->get('per_page'), ['id', $field]);

        return $this->response->success((new KeyValTransformer($request, $field))->transform($collection));
    }

    public function show(int|string $identifier, Request $request, ?string $field = 'id'): JsonResponse
    {
        $model = $this->repository
            ->whereUnique($field, $identifier)
            ->pushCriteria((new RequestCriteria($this->transformer, $request))->offCondition())
            ->firstOrFail();

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function signal(int|BaseModel $model, BaseSignalRequest $request): JsonResponse
    {
        if (! $model instanceof Model) {
            $model = $this->repository->find($model);
        }

        $user = auth()->user();

        $user->toggleReactionOn($model, $request->type, $request->value);

        return $this->response->success();
    }
}
