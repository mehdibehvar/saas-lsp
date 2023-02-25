<?php

namespace App\Modules\LMS\Assessment\DTOs;

use App\Modules\Assessment\Quiz\Models\AnswerSheet;
use App\Modules\Assessment\Quiz\Processors\QuizProcessor;

class QuizResultDTO
{
    public bool $isSuccessful;
    public string $message;
    public string $subMessage;
    public string $quizTitle;
    public int $earnedXPs;
    public int $totalXPs;
    public int $wrongAnswersCount;
    public int $rightAnswersCount;
    public array $answers;
    public int $nextSessionId;
    public string $nextSessionTitle;
    public string $productSlug;

    public function fromQuizAnswerSheetQuestions($quiz, AnswerSheet $answerSheet, $questions, QuizProcessor $quizProcessor): self
    {
        $quizResultDTO = new self();
        $quizResultDTO->isSuccessful = !($answerSheet->status->key() == 'failed');
        $quizResultDTO->message = $answerSheet->status->key() != 'failed' ? 'تبریک، شما در این آزمون قبول شده اید' : 'متاسفانه شما در این آزمون قبول نشده اید';
        $quizResultDTO->subMessage = 'برای قبولی در آزمون باید ۷۰ درصد نمره آن را دریافت نمایید';
        $quizResultDTO->quizTitle = $quiz->title;
        $quizResultDTO->earnedXPs = $answerSheet->xp ?? 0;
        $quizResultDTO->totalXPs = $quizProcessor->getTotalXPs($questions);
        $quizResultDTO->wrongAnswersCount = $answerSheet->getWrongAnswersCount();
        $quizResultDTO->rightAnswersCount = $answerSheet->getRightAnswersCount();
        $quizResultDTO->answers = $quizProcessor->prepareAnswersForResult($answerSheet, $questions);
        $quizResultDTO->nextSessionId = $quiz->next()->id ?? 0;
        $quizResultDTO->nextSessionTitle = $quiz->next()->title ?? '';
        $quizResultDTO->productSlug = $quiz->product()->slug ?? '';

        return $quizResultDTO;
    }

    /**
     * @return string
     */
    public function getNextSessionTitle(): string
    {
        return $this->nextSessionTitle;
    }

    /**
     * @return string
     */
    public function getProductSlug(): string
    {
        return $this->productSlug;
    }

    /**
     * @return bool
     */
    public function isSuccessful(): bool
    {
        return $this->isSuccessful;
    }

    /**
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @return string
     */
    public function getSubMessage(): string
    {
        return $this->subMessage;
    }

    /**
     * @return string
     */
    public function getQuizTitle(): string
    {
        return $this->quizTitle;
    }

    /**
     * @return int
     */
    public function getEarnedXPs(): int
    {
        return $this->earnedXPs;
    }

    /**
     * @return int
     */
    public function getTotalXPs(): int
    {
        return $this->totalXPs;
    }

    /**
     * @return int
     */
    public function getWrongAnswersCount(): int
    {
        return $this->wrongAnswersCount;
    }

    /**
     * @return int
     */
    public function getRightAnswersCount(): int
    {
        return $this->rightAnswersCount;
    }

    /**
     * @return array
     */
    public function getAnswers(): array
    {
        return $this->answers;
    }

    /**
     * @return int
     */
    public function getNextSessionId(): int
    {
        return $this->nextSessionId;
    }
}
