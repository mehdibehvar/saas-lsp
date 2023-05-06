<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\EntityMap\Facades\EntityMap;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Facades\UserService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class QuizController
{
    public function manager(Request $request)
    {
        $entityType = $request->get('et');
        $entityId = $request->get('ei');

        if (!EntityMap::exists($entityType)) {
            abort(404);
        }
        /* @var Model $entity */
        if ($entityId && !($entity = EntityMap::getEntity($entityType, $entityId))) {
            abort(404);
        }
        $title = isset($entity) ? $entity->title : EntityMap::toPersian($entityType);

        $quiz = Quiz::query()
            ->where('entity_type', '=', $request->get('et'))
            ->where('entity_id', '=', $request->get('ei'))
            ->firstOrCreate(
                ['entity_type' => $entityType, 'entity_id' => $entityId],
                ['is_wrapper' => ($isWrapper = !$entityId ? 1 : 0), 'created_by' => UserService::userId()]
            );

        return WebResponse::view(
            'modules.core.quiz.form',
            compact('quiz', 'title', 'entityType', 'entityId', 'isWrapper')
        );
    }

    public function createOrUpdate(Request $request, Quiz $quiz)
    {
        $data = $request->only(['type', 'difficulty_level', 'max_point', 'max_duration']);

        $quiz->type = $data['type'];
        $quiz->difficulty_level = $data['difficulty_level'] ?? null;
        $quiz->max_point = $data['max_point'] ?? null;
        $quiz->max_duration = $data['max_duration'] ?? null;
        $quiz->save();

        return JsonResponse::success('ذخیره شد.');
    }
}
