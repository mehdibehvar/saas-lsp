<?php

namespace App\Http\Controllers;

use App\Criteria\RequestCriteria;
use App\Helpers\ResponseBuilder;
use App\Http\Requests\BaseSignalRequest;
use App\Transformers\BaseTransformer;
use App\Transformers\KeyValTransformer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Prettus\Repository\Eloquent\BaseRepository;

class BaseAPIController extends Controller
{
    protected BaseRepository $repository;
    protected BaseTransformer $transformer;
    protected ResponseBuilder $response;

    public function __construct(BaseRepository $repository, BaseTransformer $transformer)
    {
        $this->repository = $repository;
        $this->transformer = $transformer;
        $this->response = new ResponseBuilder(resolve(Request::class));
    }

    public function index(Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));

        $collection = $this->repository->paginate($request->get('per_page'));

        return $this->response->success($this->transformer->transformMany($collection)->toArray());
    }

    public function keyValList(string $field, Request $request): JsonResponse
    {
        $collection = $this->repository->simplePaginate($request->get('per_page'), ['id', $field]);

        return $this->response->success((new KeyValTransformer($request, $field))->transform($collection));
    }

    public function show(int $itemId, Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));

        $model = $this->repository->find($itemId);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function store(FormRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, FormRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success();
    }

    public function signal(int|Model $model, BaseSignalRequest $request): JsonResponse
    {
        if (! $model instanceof Model) {
            $model = $this->repository->find($model);
        }

        $user = auth()->user();

        $user->toggleReactionOn($model, $request->type, $request->value);

        return $this->response->success();
    }

    public function getRepository(): BaseRepository
    {
        return $this->repository;
    }
}
