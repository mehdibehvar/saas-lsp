<?php

namespace App\Core\Quiz\Services;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\Quiz\Enums\QuestionType;
use App\Core\Quiz\Exceptions\QuizExceptions;
use App\Core\Quiz\Repositories\AnswerRepository;
use App\Core\Quiz\Repositories\AnswersheetRepository;
use App\Core\Quiz\Repositories\QuestionRepository;
use App\Core\Quiz\Services\Types\DescriptiveAnswer;
use App\Core\Quiz\Services\Types\FileAnswer;
use App\Core\Quiz\Services\Types\RepositoryAnswer;
use App\Core\User\Entities\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class QuestionService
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
            QuizExceptions::questionNotFound();
        }

        $strategy = [
            QuestionType::Descriptive->name => DescriptiveAnswer::class,
            QuestionType::File->name => FileAnswer::class,
            QuestionType::Repository->name => RepositoryAnswer::class,
        ];

        $class = resolve($strategy[$question->type->name]);

        $class->validate($question, $answer);

        try {
            DB::beginTransaction();
            $answerSheet = $this->answersheet($user, $quizId, endsAt: now());

            $normalizeAnswer = $class->normalizeAnswer($answer);

            $answerModel = $this->answerRepository->updateOrCreate([
                'quiz_id' => $quizId,
                'user_id' => $user->id,
                'answersheet_id' => $answerSheet->id,
                'question_id' => $question->id,
            ], [
                'answer' => $normalizeAnswer,
                'status' => ($status = $this->getAnswerStatus($question, $answer))->value,
                'point' => AnswerStatus::Correct == $status ? $question->max_point : null,
            ]);

            $class->action($answerModel, $answer);

            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            throw $exception;
        }

        return $answerModel;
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