<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Http\Filters\AnswersheetFilter;
use App\Core\Quiz\Validators\AnswersheetValidator;
use App\Core\User\Facades\UserService;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\Request;

class AnswersheetController
{
    public function list(Request $request)
    {
        $answersheets = (new AnswersheetFilter())
            ->quizId($request->quiz_id)
            ->userId($request->user_id)
            ->product($request->product_id)
            ->entity($request->entity_type, $request->entity_id)
            ->with([
                'quiz' => fn ($query) => $query
                    ->withCount('questions')
                    ->with(['entity' => function (MorphTo $morphTo) {
                        $morphTo->morphWith([
                            'lms_product_items' => ['product'],
                        ]);
                    }]),
                'user'
            ])
            ->paginate();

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
                    ->with('questions')
                    ->with(['entity' => function (MorphTo $morphTo) {
                        $morphTo->morphWith([
                            'lms_product_items' => ['product'],
                        ]);
                    }]),
                'user',
                'answers'
            ])
            ->firstOrFail();

        return WebResponse::view(
            'modules.core.quiz.answersheets.show',
            compact('answersheet')
        );
    }

    public function update(int $id, Request $request)
    {
        $validator = AnswersheetValidator::validateOrFail($request->all());
        $data = $validator->only(['note', 'point']);
        $answersheet = Answersheet::query()->findOrFail($id);

        $answersheet->corrected_by = UserService::userId();
        $answersheet->note = $data['note'] ?? null;
        $answersheet->setStatusAfterCorrection();
        $answersheet->point = $data['point'];
        $answersheet->save();

        return JsonResponse::success('پاسخ نامه مورد نظر بروزرسانی شد.');
    }
}
