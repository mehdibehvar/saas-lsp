<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Quiz\Services;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\Quiz\Enums\QuizType;
use App\Core\Quiz\Exceptions\QuizExceptions;
use App\Core\Quiz\Jobs\CorrectAnswersheetJob;
use App\Core\Quiz\Repositories\AnswerRepository;
use App\Core\Quiz\Repositories\QuestionRepository;
use App\Core\User\Entities\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class QuestionService
{
    public function __construct(
        private QuestionRepository $questionRepository,
        private AnswerRepository $answerRepository,
        private AnswersheetService $answersheetService,
    ) {
    }

    public function answer(User $user, int $quizId, int $questionId, mixed $userAnswer): Answer
    {
        $question = $this->questionRepository
            ->where('quiz_id', $quizId)
            ->where('id', $questionId)
            ->first()
        ;

        if (!$question) {
            throw QuizExceptions::questionNotFound();
        }

        try {
            DB::beginTransaction();
            $quiz        = $question->quiz;
            $answersheet = $this->answersheetService->startAnswersheet($user, $quiz->id);

            if ($this->checkEndDurationTime($quiz, $answersheet)) {
                throw QuizExceptions::quizDurationIsPast();
            }

            if ($this->checkAlreadyAnswer($user, $quiz, $question, $answersheet)) {
                throw QuizExceptions::quizAlreadyAnswered();
            }

            $answer = $this->submitAnswer($user, $quiz, $question, $answersheet, $userAnswer);

            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();

            throw $exception;
        }

        return $answer;
    }

    private function checkEndDurationTime(Quiz $quiz, Answersheet $answersheet): bool
    {
        if (QuizType::Descriptive === $quiz->type && AnswersheetStatus::Inprogress !== $answersheet->status) {
            return true;
        }
        if (QuizType::MultiChoice === $quiz->type
            && $quiz->max_duration
            && Carbon::parse($answersheet->starts_at)->addSeconds($quiz->max_duration)->isPast()
        ) {
            return true;
        }

        return false;
    }

    private function checkAlreadyAnswer(User $user, Quiz $quiz, Question $question, Answersheet $answersheet) : bool
    {
        return (bool) $this->answerRepository
            ->where('quiz_id',$quiz->id )
            ->where('user_id', $user->id)
            ->where('answersheet_id', $answersheet->id)
            ->where('question_id',$question->id )
            ->first();
    }

    private function submitAnswer(User $user, Quiz $quiz, Question $question, Answersheet $answersheet, mixed $answer): Answer
    {
        $class = $question->type->getAnswerStrategy();

        $class->validate($question, $answer);

        $normalizeAnswer = $class->normalizeAnswer($answer);

        $answerModel = $this->answerRepository->create([
            'quiz_id'          => $quiz->id,
            'user_id'          => $user->id,
            'answersheet_id'   => $answersheet->id,
            'question_id'      => $question->id,
            'answer'           => $normalizeAnswer,
            'status'           => $this->getAnswerStatus($question, $normalizeAnswer),
            'point'            => $this->getPoint($question, $normalizeAnswer),
            'corrected_answer' => $this->getCorrectedAnswer($question),
        ]);

        $class->action($answerModel, $answer);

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
        $correctedAnswer = $this->getCorrectedAnswer($question);
        ksort($correctedAnswer);
        ksort($answer);

        return json_encode($correctedAnswer) === json_encode($answer);
    }

    private function getCorrectedAnswer(Question $question): ?array
    {
        if (!$question->type->isMultiChoice()) {
            return null;
        }

        $options = $question->payload['options'] ?? [];

        $corrects = array_filter($options, function ($option) {
            return 1 === intval($option['is_correct']);
        });

        return array_keys($corrects);
    }

    private function getPoint(Question $question, $answer): ?int
    {
        if (!$question->type->isMultiChoice()) {
            return null;
        }

        return $this->isAnswerCorrect($question, $answer) ? $question->max_point : 0;
    }

    public function checkFinishAnswering(Answer $answer): void
    {
        $answeredCount       = $this->answerRepository
            ->where('answersheet_id', $answer->answersheet_id)
            ->count();
        $totalQuestionsCount = $this->questionRepository
            ->where('quiz_id', $answer->quiz_id)
            ->count();

        if ($answeredCount === $totalQuestionsCount) {
            $this->answersheetService->endAnswersheet($answer->answersheet);

            CorrectAnswersheetJob::dispatchSync($answer->answersheet);
        }
    }
}
