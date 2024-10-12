<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Quiz\Http\Controllers\API\V3\Client;

use App\Core\Quiz\Exceptions\QuizExceptions;
use App\Core\Quiz\Http\Requests\V3\Client\AnswerStoreRequest;
use App\Core\Quiz\Http\Transformers\V3\Client\AnswerTransformer;
use App\Core\Quiz\Repositories\AnswerRepository;
use App\Core\Quiz\Services\NewQuestionService;
use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseClientAPIController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AnswerController extends BaseClientAPIController
{
    public function __construct(AnswerRepository $repository, AnswerTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function index(Request $request): JsonResponse
    {
        $answer = $this->repository
            ->where('user_id', Auth::id())
            ->where('question_id', $request->question_id)
            ->first()
        ;

        if (!$answer) {
            return $this->response->forbidden('after answer the question, can view answer list.');
        }

        $this->repository->newQuery()
            ->pushCriteria(new RequestCriteria($this->transformer, $request))
            ->whereNot('user_id', Auth::id())
        ;

        $collection = $this->repository->paginate($request->get('per_page'));

        return $this->response->success($this->transformer->transformMany($collection)->toArray());
    }

    public function store(AnswerStoreRequest $request): JsonResponse
    {
        try {
            $answer = resolve(NewQuestionService::class)->answer(
                Auth::user(),
                $request->quiz_id,
                $request->question_id,
                $request->answer
            );
        } catch (QuizExceptions $exception) {
            return $this->response->failed($exception->getMessage(), Response::HTTP_BAD_REQUEST);
        }

        return $this->response->success($this->transformer->transformOne($answer)->toArray());
    }
}
