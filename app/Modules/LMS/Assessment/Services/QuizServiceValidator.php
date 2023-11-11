<?php

namespace App\Modules\LMS\Assessment\Services;

use App\Exceptions\LSPInvalidData;
use App\Modules\LMS\Assessment\Exceptions\Business\QuizApplicationException;
use Illuminate\Support\Carbon;

class QuizServiceValidator
{
    private QuizService $quizService;

    public function __construct(QuizService $quizService)
    {
        $this->quizService = $quizService;
    }

    public function checkIfTheLastQuestionAnswered(): bool
    {
        if (is_null($this->quizService->answerSheet)) {
            $this->quizService->answerSheet = QuizService::findAnswerSheet($this->quizService->currentQuestion, $this->quizService->quiz, $this->quizService->user);
        }
        $notAnsweredQuestions = $this->quizService->quizProcessor->notAnsweredQuestionsIDs($this->quizService->answerSheet, $this->quizService->currentQuestion, $this->quizService->questions);

        if (is_null($notAnsweredQuestions) or empty($notAnsweredQuestions)) {
            return true;
        }

        $this->firstAvailableQuestion = $notAnsweredQuestions[0];
        return false;
    }

    public function checkIfAllQuestionsAnswered(): bool
    {
        return !is_null($this->quizService->answerSheet) and $this->quizService->answerSheet->isAllQuestionsAnswered();
    }

    public function checkIfQuizIsTerminated(): bool
    {
        if (!is_null($this->quizService->answerSheet) and
            $this->quizService->answerSheet->checkIfQuizIsTerminated() and
            !$this->quizService->answerSheet->isAllQuestionsAnswered()) {

            $this->quizService->answerSheet->updateIsTimeUp(0);
            $this->quizService->quizProcessor->markNotAnsweredQuestions($this->quizService->answerSheet, $this->quizService->currentQuestion, $this->quizService->questions);

            return true;
        }

        return false;
    }

    public function checkIfQuizIsScheduled()
    {
        if (Carbon::parse($this->quizService->quiz->scheduled_for)->gt(Carbon::now())) {
            throw QuizApplicationException::quizIsScheduled();
        }
    }

    public function checkIfCurrentQuestionDoesNotExist()
    {
        if (!$this->quizService->currentQuestion) {
            throw new LSPInvalidData('سوال یافت نشد');
        }
    }
}
