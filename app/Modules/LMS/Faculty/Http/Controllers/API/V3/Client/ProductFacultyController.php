<?php

namespace App\Modules\LMS\Faculty\Http\Controllers\API\V3\Client;

use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\Faculty\Repositories\ProductFacultyRepository;
use App\Modules\LMS\Faculty\Http\Transformers\V3\Client\ProductFacultyTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductFacultyController extends BaseClientAPIController
{
    public function __construct(ProductFacultyRepository $repository, ProductFacultyTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function show(int $itemId, Request $request): JsonResponse
    {
        $this->repository
            ->where('user_id', $itemId)
            ->pushCriteria(new RequestCriteria($this->transformer, $request));

        $model = $this->repository->first();

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }
}
