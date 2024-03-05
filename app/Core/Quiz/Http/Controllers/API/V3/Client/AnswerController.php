<?php

namespace App\Core\Quiz\Http\Controllers\API\V3\Client;

use App\Core\Quiz\Exceptions\QuizExceptions;
use App\Core\Quiz\Http\Requests\V3\Client\AnswerStoreRequest;
use App\Core\Quiz\Repositories\QuizRepository;
use App\Core\Quiz\Services\QuestionService;
use App\Core\User\Facades\UserService;
use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Core\Quiz\Repositories\AnswerRepository;
use App\Core\Quiz\Http\Transformers\V3\Client\AnswerTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnswerController extends BaseClientAPIController
{
    public function __construct(
        AnswerRepository $repository,
        AnswerTransformer $transformer,
        private QuizRepository $quizRepository
    )
    {
        parent::__construct($repository, $transformer);
    }

    public function index(Request $request): JsonResponse
    {
        $answer = $this->repository
            ->pushCriteria(new RequestCriteria($this->transformer, $request))
            ->where('user_id', UserService::userId())
            ->first();

        if (! $answer) {
            return $this->response->forbidden('after answer the question, can view answer list.');
        }

        $this->repository->newQuery()
            ->pushCriteria(new RequestCriteria($this->transformer, $request))
            ->whereNot('user_id', UserService::userId());

        $collection = $this->repository->paginate($request->get('per_page'));

        return $this->response->success($this->transformer->transformMany($collection)->toArray());
    }

    public function store(AnswerStoreRequest $request): JsonResponse
    {
        try {
            $answer = resolve(QuestionService::class)->answer(
                UserService::user(),
                $request->quiz_id,
                $request->question_id,
                $request->answer
            );
        } catch (QuizExceptions $exception) {
            return $this->response->failed($exception->getMessage());
        }

        return $this->response->success($this->transformer->transformOne($answer)->toArray());
    }
}
