<?php

namespace App\Modules\LMS\Assessment\DTOs;

class KataResultDTO
{
    public $isSuccessful;
    public $message;
    public $subMessage;
    public $kataTitle;
    public $earnedXPs;
    public $totalXPs;
    public $wrongAnswersCount;
    public $rightAnswersCount;
    public $answers;
    public $nextSessionId;
    public $nextSessionTitle;
    public $productSlug;

    /**
     * @return mixed
     */
    public function isSuccessful()
    {
        return $this->isSuccessful;
    }

    /**
     * @return mixed
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * @return mixed
     */
    public function getSubMessage()
    {
        return $this->subMessage;
    }

    /**
     * @return mixed
     */
    public function getKataTitle()
    {
        return $this->kataTitle;
    }

    /**
     * @return mixed
     */
    public function getEarnedXPs()
    {
        return $this->earnedXPs;
    }

    /**
     * @return mixed
     */
    public function getTotalXPs()
    {
        return $this->totalXPs;
    }

    /**
     * @return mixed
     */
    public function getWrongAnswersCount()
    {
        return $this->wrongAnswersCount;
    }

    /**
     * @return mixed
     */
    public function getRightAnswersCount()
    {
        return $this->rightAnswersCount;
    }

    /**
     * @return mixed
     */
    public function getAnswers()
    {
        return $this->answers;
    }

    /**
     * @return mixed
     */
    public function getNextSessionId()
    {
        return $this->nextSessionId;
    }

    /**
     * @return mixed
     */
    public function getNextSessionTitle()
    {
        return $this->nextSessionTitle;
    }

    /**
     * @return mixed
     */
    public function getProductSlug()
    {
        return $this->productSlug;
    }
}
