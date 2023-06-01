<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\Quiz\Enums\QuestionType;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;

class AnswersheetController
{
    public function store(Quiz $quiz, Request $request)
    {
        $answersheet = Answersheet::init($quiz);

        $answers = $request->get('answers');
        $questions = Question::query()
            ->where('quiz_id', '=', $quiz->id)
            ->get();

        /* @var Question $question */
        foreach ($questions as $question) {
            $userAnswer = $answers[$question->id] ?? [];
            Answer::query()
                ->updateOrCreate([
                    'quiz_id' => $quiz->id,
                    'user_id' => $answersheet->user_id,
                    'answersheet_id' => $answersheet->id,
                    'question_id' => $question->id,
                ], [
                    'answer' => $userAnswer,
                    'status' => $this->getStatus($question, $userAnswer),
                    'point' => isset($isCorrect) && $isCorrect ? $question->max_point : null,
                ]);
        }

        $questions->load([
            'answers' => function ($query) {
                $query->where('user_id', '=', UserService::userId());
            }
        ]);
        $html = WebResponse::viewRender(
            'modules.core.quiz.components.questions',
            compact('quiz', 'questions')
        );

        return JsonResponse::success('پاسخ شما با موفقیت ذخیره شد.', compact('html'));
    }

    public function getStatus(Question $question, $answer)
    {
        if ($question->is_survey || $question->type == QuestionType::Likert) {
            return AnswerStatus::Survey->value;
        }

        if (in_array($question->type, [QuestionType::File, QuestionType::Descriptive, QuestionType::Repository])) {
            return AnswerStatus::Pending->value;
        }

        if ($this->answerIsCorrect($question, $answer)) {
            return AnswerStatus::Correct->value;
        }

        return AnswerStatus::Incorrect->value;
    }

    public function answerIsCorrect(Question $question, $answer)
    {
        if ($question->type == QuestionType::MultiChoice) {
            $options = $question->payload['options'] ?? [];
            foreach ($options as $option) {
                if (isset($option['is_correct']) && $option['is_correct'] == 1 && !in_array($option['text'], $answer)) {
                    return false;
                }
            }
        }

        return true;
    }
}
