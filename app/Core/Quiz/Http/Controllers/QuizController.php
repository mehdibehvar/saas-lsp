<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Enums\QuizType;
use App\Core\Quiz\Http\Filters\QuestionFilter;
use App\Core\Quiz\Http\Filters\QuizFilter;
use App\Core\Quiz\Http\Transformers\QuizTransformer;
use App\Core\Quiz\Validators\QuizManagerValidator;
use App\Core\Quiz\Validators\QuizValidator;
use App\Core\User\Facades\UserService;
use App\Helpers\DynamicRepo;
use Illuminate\Http\Request;

class QuizController
{
    public function list(Request $request)
    {
        $quizzes = (new QuizFilter())
            ->entityType($request->entity_type)
            ->type($request->type)
            ->product($request->product_id)
            ->accessMine(UserService::user())
            ->with('entity.product')
            ->withCount([
                'questions',
                'answersheets',
                'answersheets as answersheets_no_correction_count' => fn ($query) => $query->where('status', AnswersheetStatus::AwaitingCorrection),
            ])
            ->withSum('answersheets', 'point')
            ->paginate();

        $quizzes = QuizTransformer::collection($request, $quizzes);

        return WebResponse::view(
            'modules.core.quiz.list',
            compact('quizzes')
        );
    }

    public function manager(Request $request)
    {
        $validator = QuizManagerValidator::validateOrFail($request->all());
        $data = $validator->only([
            'entity_type', 'entity_id', 'is_wrapper', 'type'
        ]);
        $entityType = $data['entity_type'];
        $entityId = $data['entity_id'] ?? null;

        $title = DynamicRepo::getTitle($entityType, $entityId);

        if ($entityType === 'lms_product_items' && isset($entity)) {
            $productTitle = DynamicRepo::getTitle('lms_products', $entity->product_id);
            $title = $productTitle.' ('.$title.')';
        }

        $quiz = Quiz::query()
            ->updateOrCreate(
                ['entity_type' => $entityType, 'entity_id' => $entityId],
                [
                    'is_wrapper' => $data['is_wrapper'] ?? (!$entityId ? 1 : 0),
                    'created_by' => UserService::userId(),
                    'type' => $data['type'] ?? QuizType::Hybrid->value,
                ]
            )->fresh();

        $questions = (new QuestionFilter())
            ->where('quiz_id', '=', $quiz->id)
            ->accessMine(UserService::user())
            ->with('attachments')
            ->latest()
            ->get();

        return WebResponse::view(
            'modules.core.quiz.form',
            compact('quiz', 'questions', 'title')
        );
    }

    public function update(Request $request, Quiz $quiz)
    {
        $validator = QuizValidator::validateOrFail($request->all());
        $data = $validator->only([
            'difficulty_level', 'max_point', 'passing_percent',
            'max_duration', 'is_active',
        ]);

        $quiz->passing_percent = $data['passing_percent'] ?? null;
        $quiz->difficulty_level = $data['difficulty_level'] ?? null;
        $quiz->max_point = $data['max_point'] ?? null;
        $quiz->max_duration = isset($data['max_duration']) ? $data['max_duration'] * 60 : null;
        $quiz->is_active = isset($data['is_active']);
        $quiz->save();

        return JsonResponse::success('ذخیره شد.');
    }
}
