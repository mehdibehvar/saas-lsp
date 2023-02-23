<?php

namespace App\Modules\LMS\Assessment\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class AnswerExceptionApplication extends BusinessException
{
    private const TIME_IS_UP = 'زمان به پایان رسیده است';
    private const CAN_NOT_ANSWER_A_SCORED_QUESTION = 'سوال از قبل امتیاز داده شده است';
    private const ALREADY_SCORED = 'از قبل امیتاز داده شده است';
    private const MAX_SCORE_VIOLATION = 'امیتاز بیشتر از حد مجاز';

    public static function timeIsUp(): self
    {
        return new self(self::TIME_IS_UP);
    }

    public static function canNotAnswerScoredQuestion(): self
    {
        return new self(self::CAN_NOT_ANSWER_A_SCORED_QUESTION);
    }

    public static function alreadyScored(): self
    {
        return new self(self::ALREADY_SCORED);
    }

    public static function maxScoreViolation(): self
    {
        return new self(self::MAX_SCORE_VIOLATION);
    }
}
