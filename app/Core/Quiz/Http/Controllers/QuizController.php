<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Enums\QuizType;
use App\Core\Quiz\Http\Filters\QuestionFilter;
use App\Core\Quiz\Http\Filters\QuizFilter;
use App\Core\Quiz\Http\Transformers\QuizListTransformer;
use App\Core\Quiz\Http\Transformers\QuizManagerTransformer;
use App\Core\Quiz\Validators\QuizManagerValidator;
use App\Core\Quiz\Validators\QuizValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController
{
    public function list(Request $request)
    {
        $quizzes = (new QuizFilter())
            ->type($request->type)
            ->product($request->product_id)
            ->accessMine(Auth::user())
            ->with(['productItem' => fn ($query) => $query->withTrashed()->with(['product' => fn ($query) => $query->withTrashed()])])
            ->withCount([
                'questions',
                'answersheets',
                'answersheets as answersheets_no_correction_count' => fn ($query) => $query->where('status', AnswersheetStatus::AwaitingCorrection),
            ])
            ->withSum('answersheets', 'point')
            ->paginate();

        $quizzes = QuizListTransformer::collection($request, $quizzes);

        return WebResponse::view(
            'modules.core.quiz.list',
            compact('quizzes')
        );
    }

    public function manager(Request $request)
    {
        $validator = QuizManagerValidator::validateOrFail($request->all());
        $data = $validator->only([
            'product_item_id', 'is_wrapper', 'type'
        ]);
        $productItemId = $data['product_item_id'];


        $quiz = Quiz::query()
            ->updateOrCreate(
                ['product_item_id' => $productItemId],
                [
                    'is_wrapper' => $data['is_wrapper'] ?? (!$productItemId ? 1 : 0),
                    'created_by' => Auth::id(),
                    'type' => $data['type'] ?? QuizType::Hybrid->value,
                ]
            )->fresh();

        $questions = (new QuestionFilter())
            ->where('quiz_id', '=', $quiz->id)
            ->accessMine(Auth::user())
            ->with('media')
            ->latest()
            ->get();

        $transform = (new QuizManagerTransformer($request, $quiz, $questions))->transform();

        return WebResponse::view('modules.core.quiz.form', $transform);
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
