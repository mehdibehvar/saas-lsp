<?php

namespace App\Core\Quiz\Http\Middlewares;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Quiz\Repositories\QuizRepository;
use App\Core\Quiz\Services\QuizAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizAccessMiddleware
{
    public function __construct(
        private QuizRepository $repository,
        private QuizAccessService $quizAccessService,
    ) {
    }

    public function handle(Request $request, \Closure $next)
    {
        $quiz = $this->repository->find($request->quiz_id);

        if (! $quiz || ! $this->quizAccessService->access($quiz, Auth::user())) {
            return JsonResponse::forbidden('شما دسترسی لازم به این آزمون را ندارید.');
        }

        return $next($request);
    }
}