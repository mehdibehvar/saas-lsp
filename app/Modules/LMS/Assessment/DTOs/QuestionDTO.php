<?php

namespace App\Modules\LMS\Assessment\DTOs;

use App\Modules\Assessment\Quiz\Models\QuizDifficultyLevel;
use App\Modules\Assessment\Quiz\Models\Question;
use Carbon\Carbon;

final class QuestionDTO
{
    public string $quizTitle;
    public Carbon $leftTime;
    public string $questionTitle;
    public array $questionOptions;
    public int $currentQuestionNumber;
    public int $questionNumbers;
    public string $difficultyLevelXP;
    public int $quizId;
    public int $questionId;

    public function fromQuizQuestionTerminatedAt($quiz, Question $currentQuestion, $questions, Carbon $terminatedAt): self
    {
        $questionDTO = new self();
        $questionDTO->quizId = $quiz->id;
        $questionDTO->questionId = $currentQuestion->id;
        $questionDTO->quizTitle = $quiz->title;
        $questionDTO->leftTime = \Illuminate\Support\Carbon::now()->sub($terminatedAt);
        $questionDTO->questionTitle = $currentQuestion->question;
        $questionDTO->questionOptions = $currentQuestion->options;
        $questionDTO->currentQuestionNumber = array_search($currentQuestion->id, $questions->pluck('id')->toArray()) + 1;
        $questionDTO->questionNumbers = $questions->count();
        $questionDTO->difficultyLevelXP = QuizDifficultyLevel::from_string(strtoupper($currentQuestion->difficulty_level))->mark();

        return $questionDTO;
    }

    /**
     * @return int
     */
    public function getQuizId(): int
    {
        return $this->quizId;
    }

    /**
     * @return int
     */
    public function getQuestionId(): int
    {
        return $this->questionId;
    }

    /**
     * @return string
     */
    public function getQuizTitle(): string
    {
        return $this->quizTitle;
    }

    /**
     * @return Carbon
     */
    public function getLeftTime(): Carbon
    {
        return $this->leftTime;
    }

    /**
     * @return string
     */
    public function getQuestionTitle(): string
    {
        return $this->questionTitle;
    }

    /**
     * @return array
     */
    public function getQuestionOptions(): array
    {
        return $this->questionOptions;
    }

    /**
     * @return int
     */
    public function getCurrentQuestionNumber(): int
    {
        return $this->currentQuestionNumber;
    }

    /**
     * @return int
     */
    public function getQuestionNumbers(): int
    {
        return $this->questionNumbers;
    }

    /**
     * @return string
     */
    public function getDifficultyLevelXP(): string
    {
        return $this->difficultyLevelXP;
    }

    public function getLinkForPagination(int $questionId = 0): string
    {
        if ($questionId == 0)
            $questionId = $this->questionId;
        return "/app/quiz/$this->quizId/question/$questionId";
    }
}
