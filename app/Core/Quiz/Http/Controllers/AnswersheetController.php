<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Http\Filters\AnswersheetFilter;
use App\Core\Quiz\Http\Transformers\AnswersheetListTransformer;
use App\Core\Quiz\Http\Transformers\AnswersheetShowTransformer;
use App\Core\Quiz\Services\AnswersheetService;
use App\Core\Quiz\Validators\AnswersheetValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnswersheetController
{
    public function list(Request $request)
    {
        $answersheets = (new AnswersheetFilter())
            ->quizId($request->quiz_id)
            ->userId($request->user_id)
            ->product($request->product_id)
            ->productItem($request->product_item_id)
            ->accessMine(Auth::user())
            ->orderByFieldValue('status', [AnswersheetStatus::AwaitingCorrection])
            ->orderBy('id')
            ->with([
                'quiz' => fn ($query) => $query
                    ->withTrashed()
                    ->withCount('questions')
                    ->with(['productItem' => function ($query) {
                        $query->withTrashed()->with(['product' => fn ($query) => $query->withTrashed()]);
                    }]),
                'user'
            ])
            ->paginate();

        $answersheets = AnswersheetListTransformer::collection($request, $answersheets);

        return WebResponse::view(
            'modules.core.quiz.answersheets.list',
            compact('answersheets')
        );
    }

    public function show(int $id, Request $request)
    {
        $answersheet = (new AnswersheetFilter())
            ->where('id', '=', $id)
            ->with([
                'quiz' => fn ($query) => $query
                    ->with(['productItem' => function ($query) {
                        $query->withTrashed()->with(['product' => fn ($query) => $query->withTrashed()]);
                    }, 'questions']),
                'user',
                'answers'
            ])
            ->firstOrFail();

        $answersheet = (new AnswersheetShowTransformer($request, $answersheet))->resolve();

        return WebResponse::view(
            'modules.core.quiz.answersheets.show',
            compact('answersheet')
        );
    }

    public function update(int $id, Request $request)
    {
        $validator = AnswersheetValidator::validateOrFail($request->all());
        $data = $validator->only(['note']);
        $answersheet = Answersheet::query()->findOrFail($id);

        resolve(AnswersheetService::class)->correction($answersheet, Auth::user(), $data['note']);

        return JsonResponse::success('پاسخ نامه مورد نظر بروزرسانی شد.', ['backUrl' => route('core.quiz.answersheet.next', $answersheet->quiz_id)]);
    }

    public function next(int $quizId)
    {
        $answersheet = (new AnswersheetFilter())
            ->where('quiz_id', '=',$quizId)
            ->where('status', '=',AnswersheetStatus::AwaitingCorrection)
            ->accessMine(Auth::user())
            ->first();

        $backUrl = route('core.quiz.answersheet.list');
        if ($answersheet) {
            $backUrl = route('core.quiz.answersheet.show', $answersheet->id);
        }

        return WebResponse::redirect($backUrl);
    }
}
