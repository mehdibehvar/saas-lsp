<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Enums\QuestionType;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;

class AnswersheetController
{
    public function store(Quiz $quiz, Request $request)
    {
        /* @var Answersheet $answersheet*/
        $answersheet = Answersheet::query()
            ->updateOrCreate([
                'quiz_id' => $quiz->id,
                'user_id' => UserService::userId(),
            ], [
                'status' => AnswersheetStatus::Inprogress,
                'ends_at' => now(),
            ]);

        $answers = $request->get('answers');
        $questions = Question::query()
            ->where('quiz_id', '=', $quiz->id)
            ->get();

        foreach ($answers as $questionId => $userAnswer) {
            /* @var Question $question */
            $question = $questions->where('id', '=', $questionId)->first();
            if (!$question) {
                continue;
            }

            Answer::query()
                ->updateOrCreate([
                    'quiz_id' => $quiz->id,
                    'user_id' => $answersheet->user_id,
                    'answersheet_id' => $answersheet->id,
                    'question_id' => $questionId,
                ], [
                    'answer' => $userAnswer,
                    'is_correct' => ($isCorrect = $this->answerIsCorrect($question, $userAnswer)),
                    'point' => $isCorrect ? $question->max_point : null,
                ]);
        }
        $questions->load([
            'answers' => function($query) {
                $query->where('user_id', '=', UserService::userId());
            }
        ]);
        $html = WebResponse::viewRender(
            'modules.core.quiz.components.questions',
            compact('quiz', 'questions')
        );

        return JsonResponse::success('پاسخ شما با موفقیت ذخیره شد.', compact('html'));
    }

    public function answerIsCorrect(Question $question, $answer)
    {
        if ($question->type == QuestionType::MultiChoice) {
            $options = $question->payload['options'] ?? [];
            foreach ($options as $option) {
                if (isset($option['is_correct']) && $option['is_correct'] == 1 && $answer == $option['text']) {
                    return true;
                }
            }
        }

        return null;
    }
}
