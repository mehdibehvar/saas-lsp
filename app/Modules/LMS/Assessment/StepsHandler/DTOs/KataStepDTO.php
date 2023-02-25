<?php

namespace App\Modules\LMS\Assessment\StepsHandler\DTOs;

use App\Modules\LMS\Assessment\DTOs\AssessmentDTO;
use App\Modules\LMS\Assessment\DTOs\KataDTO;
use App\Modules\LMS\Assessment\DTOs\KataResultDTO;
use App\Modules\LMS\Assessment\Entities\Kata\AnswerSheet;
use App\Modules\LMS\Assessment\StepsHandler\Contracts\StepsDTOInterface;

class KataStepDTO implements StepsDTOInterface
{
    private ?AnswerSheet $answerSheet;
    private ?KataDTO $kataDTO;
    private ?AssessmentDTO $userAssessmentDTO;
    private ?string $viewAddress;
    private $resultDTO;
    private string $stepInPersian;
    private string $title;

    /**
     * @param AnswerSheet|null $answerSheet
     */
    public function setAnswerSheet(?AnswerSheet $answerSheet): void
    {
        $this->answerSheet = $answerSheet;
    }

    public function setKataDTO(?KataDTO $kataDTO): void
    {
        $this->kataDTO = $kataDTO;
    }

    public function setUserAssessmentDTO(?AssessmentDTO $userAssessmentDTO): void
    {
        $this->userAssessmentDTO = $userAssessmentDTO;
    }

    public function setViewAddress(?string $viewAddress): void
    {
        $this->viewAddress = $viewAddress;
    }

    public function setResultDTO(?KataResultDTO $kataResultDTO): void
    {
        $this->resultDTO = $kataResultDTO;
    }

    public function setStepInPersian($stepInPersian): void
    {
        $this->stepInPersian = $stepInPersian;
    }

    public function setTitle($title): void
    {
        $this->title = $title;
    }

    public function getAnswerSheet(): ?AnswerSheet
    {
        return $this->answerSheet;
    }

    public function getKataDTO(): ?KataDTO
    {
        return $this->kataDTO;
    }

    public function getUserAssessmentDTO(): ?AssessmentDTO
    {
        return $this->userAssessmentDTO;
    }

    public function getResultDTO()
    {
        return $this->resultDTO;
    }

    public function getStepInPersian(): string
    {
        return $this->stepInPersian;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getViewAddress(): ?string
    {
        return $this->viewAddress;
    }
}
