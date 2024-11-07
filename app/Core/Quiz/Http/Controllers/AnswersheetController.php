<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Http\Filters\AnswersheetFilter;
use App\Core\Quiz\Http\Transformers\AnswersheetListTransformer;
use App\Core\Quiz\Http\Transformers\AnswersheetShowTransformer;
use App\Core\Quiz\Services\AnswersheetService;
use App\Core\Quiz\Validators\AnswersheetValidator;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Services\EntitiesMapService;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnswersheetController
{
    public function list(Request $request)
    {
        $entityType = $request->entity_type;
        $entityId = $request->entity_id;
        if ($request->product_id) {
            [$entityType, $entityId] = str($request->product_id)->explode(',')->toArray();
        }

        $title = EntitiesMap::toPersian($entityType);
        if ($entity = EntitiesMapService::getEntity($entityType, $entityId)) {
            $title = $entity->name_fa ?? ($entity->name ?? $entity->title);

            if (
                $entityType === 'lms_product_items' &&
                ($product = EntitiesMapService::getEntity('lms_products', $entity->product_id))
            ) {
                $title = $product->title.' ('.$title.')';
            }
        }

        $answersheets = (new AnswersheetFilter())
            ->quizId($request->quiz_id)
            ->userId($request->user_id)
            ->product($request->product_id)
            ->entity($entityType, $entityId)
            ->accessMine(Auth::user())
            ->orderByFieldValue('status', [AnswersheetStatus::AwaitingCorrection])
            ->orderBy('id')
            ->with([
                'quiz' => fn ($query) => $query
                    ->withTrashed()
                    ->withCount('questions')
                    ->with(['entity' => function (MorphTo $morphTo) {
                        $morphTo->constrain(
                            [
                                ProductItem::class => function ($query) {
                                    $query->withTrashed()->with(['product' => fn ($query) => $query->withTrashed()]);
                                },
                            ]
                        );
                    }]),
                'user'
            ])
            ->paginate();

        $answersheets = AnswersheetListTransformer::collection($request, $answersheets);

        return WebResponse::view(
            'modules.core.quiz.answersheets.list',
            compact('answersheets', 'title')
        );
    }

    public function show(int $id, Request $request)
    {
        $answersheet = (new AnswersheetFilter())
            ->where('id', '=', $id)
            ->with([
                'quiz' => fn ($query) => $query
                    ->with(['entity' => function (MorphTo $morphTo) {
                        $morphTo->constrain(
                            [
                                ProductItem::class => function ($query) {
                                    $query->withTrashed()->with(['product' => fn ($query) => $query->withTrashed()]);
                                },
                            ]
                        );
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
