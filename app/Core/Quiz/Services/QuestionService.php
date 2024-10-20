<?php

namespace App\Core\Quiz\Services;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\Quiz\Enums\QuestionType;
use App\Core\Quiz\Events\AnswerStored;
use App\Core\Quiz\Exceptions\QuizExceptions;
use App\Core\Quiz\Repositories\AnswerRepository;
use App\Core\Quiz\Repositories\QuestionRepository;
use App\Core\Quiz\Services\Types\DescriptiveAnswer;
use App\Core\Quiz\Services\Types\FileAnswer;
use App\Core\Quiz\Services\Types\LikertAnswer;
use App\Core\Quiz\Services\Types\MultiChoiceAnswer;
use App\Core\Quiz\Services\Types\RepositoryAnswer;
use App\Core\User\Entities\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class QuestionService
{
    public function __construct(
        private QuestionRepository $questionRepository,
        private AnswerRepository $answerRepository,
    ) {
    }

    public function answer(User $user, int $quizId, int $questionId, mixed $answer): Answer
    {
        $question = $this->questionRepository
            ->where('quiz_id', $quizId)
            ->where('id', $questionId)
            ->first();

        if (! $question) {
            throw QuizExceptions::questionNotFound();
        }

        $strategy = [
            QuestionType::Descriptive->name => DescriptiveAnswer::class,
            QuestionType::File->name => FileAnswer::class,
            QuestionType::Repository->name => RepositoryAnswer::class,
            QuestionType::MultiChoice->name => MultiChoiceAnswer::class,
            QuestionType::Likert->name => LikertAnswer::class,
        ];

        $class = resolve($strategy[$question->type->name]);

        $class->validate($question, $answer);

        try {
            DB::beginTransaction();
            $answersheet = resolve(AnswersheetService::class)->updateOrCreate($user, $quizId, endsAt: now());

            if (
                $question->quiz->max_duration &&
                Carbon::parse($answersheet->starts_at)->addSeconds($question->quiz->max_duration)->isPast()
            ) {
                throw QuizExceptions::quizDurationIsPast();
            }

            $normalizeAnswer = $class->normalizeAnswer($answer);

            $answerModel = $this->answerRepository->updateOrCreate([
                'quiz_id' => $quizId,
                'user_id' => $user->id,
                'answersheet_id' => $answersheet->id,
                'question_id' => $question->id,
            ], [
                'answer' => $normalizeAnswer,
                'status' => $this->getAnswerStatus($question, $normalizeAnswer),
                'point' => $this->getPoint($question, $normalizeAnswer),
                'corrected_answer' => $this->getCorrectedAnswer($question),
            ]);

            $class->action($answerModel, $answer);

            event(new AnswerStored($answerModel, $user));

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

        $correctedAnswer = $this->getCorrectedAnswer($question);
        ksort($correctedAnswer);
        ksort($answer);

        return json_encode($correctedAnswer) === json_encode($answer);
    }

    private function getCorrectedAnswer(Question $question): ?array
    {
        if (! $question->type->isMultiChoice()) {
            return null;
        }

        $options = $question->payload['options'] ?? [];

        $corrects = array_filter($options, function ($option) {
            return $option['is_correct'] == 1;
        });

        return array_keys($corrects);
    }

    private function getPoint(Question $question, $answer): ?int
    {
        if (! $question->type->isMultiChoice()) {
            return null;
        }

        return $this->isAnswerCorrect($question, $answer) ? $question->max_point : 0;
    }
}