<?php

namespace App\Modules\LMS\Assessment\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class QuizApplicationException extends BusinessException
{
    private const QUESTION_DOES_NOT_EXISTS_FOR_THIS_QUIZ = 'سوال برای این آزمون وجود ندارد';
    private const QUIZ_IS_FINISHED = 'آزمون به پایان رسیده است';
    private const QUIZ_IS_SCHEDULED = 'آزمون زمان بندی شده است';
    private const QUIZ_TIME_EXPIRED = 'زمان آزمون منقضی شده است';

    public static function questionDoesNotExistForThisQuiz(): self
    {
        return new self(self::QUESTION_DOES_NOT_EXISTS_FOR_THIS_QUIZ);
    }

    public static function quizIsFinished(): self
    {
        return new self(self::QUIZ_IS_FINISHED);
    }

    public static function quizIsScheduled(): self
    {
        return new self(self::QUIZ_IS_SCHEDULED);
    }

    public static function quizTimeExpired(): self
    {
        return new self(self::QUIZ_TIME_EXPIRED);
    }
}
