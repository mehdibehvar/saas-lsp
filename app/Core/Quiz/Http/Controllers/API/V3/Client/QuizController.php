<?php

namespace App\Core\Quiz\Http\Controllers\API\V3\Client;

use App\Core\Quiz\Services\QuizAccessService;
use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Core\Quiz\Repositories\QuizRepository;
use App\Core\Quiz\Http\Transformers\V3\Client\QuizTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends BaseClientAPIController
{
    public function __construct(
        QuizRepository $repository,
        QuizTransformer $transformer,
        private QuizAccessService $quizAccessService
    )
    {
        parent::__construct($repository, $transformer);
    }

    public function show(int|string $identifier, Request $request, ?string $field = 'id'): JsonResponse
    {
        $this->repository->pushCriteria((new RequestCriteria($this->transformer, $request))->offCondition());

        $model = $this->repository
            ->whereUnique($field, $identifier)
            ->firstOrFail();

        if (! $this->quizAccessService->access($model, Auth::user())) {
            return $this->response->forbidden('شما دسترسی لازم به این آزمون را ندارید.');
        }

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }
}
