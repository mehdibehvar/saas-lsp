<?php

namespace App\Modules\LMS\Assessment\StepsHandler\DTOs;

use App\Modules\LMS\Assessment\DTOs\AssessmentDTO;
use App\Modules\LMS\Assessment\DTOs\QuizResultDTO;
use App\Modules\LMS\Assessment\Entities\Quiz\AnswerSheet;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\StepsDTOInterface;

class QuizStepDTO implements StepsDTOInterface
{
    private $answerSheet;
    private $quizDTO;
    private $userAssessmentDTO;
    private $viewAddress;
    private $resultDTO;
    private $stepInPersian;
    private $title;

    public function setAnswerSheet(?AnswerSheet $answerSheet): void
    {
        $this->answerSheet = $answerSheet;
    }

    public function setQuizDTO(?array $quizDTO): void
    {
        $this->quizDTO = $quizDTO;
    }

    public function setUserAssessmentDTO(?AssessmentDTO $userAssessmentDTO): void
    {
        $this->userAssessmentDTO = $userAssessmentDTO;
    }

    public function setViewAddress(?string $viewAddress): void
    {
        $this->viewAddress = $viewAddress;
    }

    public function setResultDTO(?QuizResultDTO $quizResultDTO): void
    {
        $this->resultDTO = $quizResultDTO;
    }

    public function setStepInPersian($stepInPersian): void
    {
        $this->stepInPersian = $stepInPersian;
    }

    public function setTitle($title): void
    {
        $this->title = $title;
    }

    /**
     * @return AnswerSheet|null
     */
    public function getAnswerSheet(): ?AnswerSheet
    {
        return $this->answerSheet;
    }

    public function getQuizDTO()
    {
        return $this->quizDTO;
    }

    public function getUserAssessmentDTO(): ?AssessmentDTO
    {
        return $this->userAssessmentDTO;
    }

    public function getResultDTO()
    {
        return $this->resultDTO;
    }

    public function getStepInPersian()
    {
        return $this->stepInPersian;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getViewAddress(): ?string
    {
        return $this->viewAddress;
    }
}
