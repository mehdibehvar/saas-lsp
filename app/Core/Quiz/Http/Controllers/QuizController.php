<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\EntityMap\Facades\EntityMap;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Enums\QuizType;
use App\Core\Quiz\Validators\QuizValidator;
use App\Core\User\Facades\UserService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class QuizController
{
    public function manager(Request $request)
    {
        $entityType = $request->get('et');
        $entityId = $request->get('ei');
        $isWrapper = $request->get('is_wrapper');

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
                [
                    'is_wrapper' => $isWrapper ?? (!$entityId ? 1 : 0),
                    'created_by' => UserService::userId(),
                    'type' => QuizType::fitEntityType($entityType)
                ]
            );
        $questions = Question::query()
            ->with('attachments')
            ->where('quiz_id', '=', $quiz->id)
            ->latest()
            ->get();

        return WebResponse::view(
            'modules.core.quiz.form',
            compact('quiz', 'questions', 'title')
        );
    }

    public function createOrUpdate(Request $request, Quiz $quiz)
    {
        $validator = QuizValidator::validateOrFail($request->all());
        $data = $validator->only([
            'type', 'difficulty_level', 'max_point',
            'max_duration', 'is_active',
        ]);

        $quiz->type = $data['type'];
        $quiz->difficulty_level = $data['difficulty_level'] ?? null;
        $quiz->max_point = $data['max_point'] ?? null;
        $quiz->max_duration = isset($data['max_duration']) ? $data['max_duration'] * 60 : null;
        $quiz->is_active = isset($data['is_active']);
        $quiz->save();

        return JsonResponse::success('ذخیره شد.');
    }
}
