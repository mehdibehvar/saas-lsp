<?php

namespace App\Core\Quiz\Http\Controllers\API\V3\Client;

use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Core\Quiz\Repositories\QuizRepository;
use App\Core\Quiz\Http\Transformers\V3\Client\QuizTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizController extends BaseClientAPIController
{
    public function __construct(QuizRepository $repository, QuizTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function show(int|string $itemId, Request $request): JsonResponse
    {
        $this->repository
            ->pushCriteria(new RequestCriteria($this->transformer, $request))
            ->where('entity_type', $request->entity_type)
            ->where('entity_id', $request->entity_id);

        $model = $this->repository->first();

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }
}
