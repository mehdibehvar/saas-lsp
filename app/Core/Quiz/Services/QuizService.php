<?php

namespace App\Core\Quiz\Services;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\Quiz\Repositories\AnswerRepository;
use App\Core\Quiz\Repositories\AnswersheetRepository;
use App\Core\Quiz\Repositories\QuestionRepository;
use App\Core\User\Entities\User;
use Carbon\Carbon;

class QuizService
{
    public function __construct(
        private QuestionRepository $questionRepository,
        private AnswersheetRepository $answersheetRepository,
        private AnswerRepository $answerRepository,
    ) {
    }

    public function answersheet(User $user, int $quizId, Carbon|null $startsAt = null, Carbon|null $endsAt = null): Answersheet
    {
        $answersheet = $this->answersheetRepository
            ->where('quiz_id', $quizId)
            ->where('user_id', $user->id)
            ->first();

        $data = [
            'quiz_id' => $quizId,
            'user_id' => $user->id,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'status' => AnswersheetStatus::Inprogress,
        ];

        if (! $answersheet) {
            return $this->answersheetRepository->create($data);
        }

        if ($startsAt && !$answersheet->starts_at) {
            $answersheet->update(['starts_at' => $startsAt,]);
        }

        if ($endsAt) {
            $answersheet->update(['ends_at' => $endsAt,]);
        }

        return $answersheet;
    }

    public function answer(User $user, int $quizId, int $questionId, mixed $answer): Answer
    {
        $question = $this->questionRepository
            ->where('quiz_id', $quizId)
            ->where('id', $questionId)
            ->first();

        if (! $question) {
            throw new \Exception('question not found.');
        }

        $answerSheet = $this->answersheet($user, $quizId, endsAt: now());

        return $this->answerRepository->updateOrCreate([
            'quiz_id' => $quizId,
            'user_id' => $user->id,
            'answersheet_id' => $answerSheet->id,
            'question_id' => $question->id,
        ], [
            'answer' => $answer,
            'status' => ($status = $this->getAnswerStatus($question, $answer))->value,
            'point' => AnswerStatus::Correct == $status ? $question->max_point : null,
        ]);
    }

    private function getAnswerStatus(Question $question, mixed $answer): AnswerStatus
    {
        if ($question->is_survey || $question->type->isLikert()) {
            return AnswerStatus::Survey;
        }

        if ($question->type->isMultiChoice()) {
            return $this->isAnswerCorrect($question, $answer) ? AnswerStatus::Correct : AnswerStatus::Incorrect;
        }

        // need to be correction
        return AnswerStatus::Pending;
    }

    private function isAnswerCorrect(Question $question, $answer): bool
    {
        if (! $question->type->isMultiChoice()) {
            return false;
        }

        $options = $question->payload['options'] ?? [];
        foreach ($options as $option) {
            $isOptionCorrect = isset($option['is_correct']) && $option['is_correct'] == 1;
            // If the correct option is not in the answers
            if ($isOptionCorrect && ! in_array($option['text'], (array) $answer)) {
                return false;
            }
            // If the wrong option was in the answers
            if (! $isOptionCorrect && in_array($option['text'], (array) $answer)) {
                return false;
            }
        }

        return true;
    }
}