<?php

namespace App\Modules\LMS\Faculty\Http\Controllers\API\V3\Client;

use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\Faculty\Repositories\FacultyRepository;
use App\Modules\LMS\Faculty\Http\Transformers\V3\Client\FacultyTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FacultyController extends BaseClientAPIController
{
    public function __construct(FacultyRepository $repository, FacultyTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function index(Request $request): JsonResponse
    {
        $this->repository->where('status', true);

        return parent::index($request);
    }

    public function show(int $itemId, Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));

        $model = $this->repository
            ->where('status', true)
            ->where('user_id', $itemId)
            ->first();

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }
}
