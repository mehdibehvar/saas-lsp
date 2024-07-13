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
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));

        $model = $this->repository
            ->with([
                'creator',
                'answersheets',
                'answers',
                'questions',
                'entity',
                'entity.media',
                'questions.attachments',
                'questions.media'
            ])
            ->firstOrFail();

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }
}
