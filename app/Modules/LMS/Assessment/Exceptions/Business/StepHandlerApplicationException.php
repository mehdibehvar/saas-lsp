<?php

namespace App\Modules\LMS\Assessment\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class StepHandlerApplicationException extends BusinessException
{
    private const CAUSE_STEP_IS_NOT_ACTIVE = 'این مرحله غیرفعال می باشد';
    private const TEST_IS_STARTED = 'آزمون شروع شده است';
    private const USER_CAN_NOT_START_THE_TEST_AGAIN = 'نمیتوان دوباره آزمون را شروع کرد';
    private const USER_MUST_WAIT_FOR_THE_CURRENT_STEP_RESULT = 'ابتدا باید منتظر جواب آزمون باشید.';
    private const USER_MUST_WAIT_TILL_ASSESSMENT_STARTS = 'باید تا زمان شروع آزمون منتظر بمانید';
    private const ASSESSMENT_IS_FINISHED = 'آزمون شما به پایان رسیده است';
    private const ASSESSMENT_RESULT_HAS_SHOWN = 'نتیجه آزمون به شما نمایش داده شده است';
    private const CAN_NOT_CHANGE_STATUS_TO_WELCOME = 'نمیتوان وضعیت را دوباره به <شروع> درآورد.';
    private const USER_MUST_FINISH_CURRENT_STEP = 'ابتدا باید آزمون خود را تمام کنید';

    public static function causeStepIsNotActive(): self
    {
        return new self(self::CAUSE_STEP_IS_NOT_ACTIVE);
    }

    public static function testIsStarted(): self
    {
        return new self(self::TEST_IS_STARTED);
    }

    public static function userCanNotStartTheTestAgain(): self
    {
        return new self(self::USER_CAN_NOT_START_THE_TEST_AGAIN);
    }

    public static function userMustWaitForTheCurrentStepResult(): self
    {
        return new self(self::USER_MUST_WAIT_FOR_THE_CURRENT_STEP_RESULT);
    }

    public static function userMustWaitTillAssessmentStarts(): self
    {
        return new self(self::USER_MUST_WAIT_TILL_ASSESSMENT_STARTS);
    }

    public static function assessmentIsFinished(): self
    {
        return new self(self::ASSESSMENT_IS_FINISHED);
    }

    public static function assessmentResultHasShown(): self
    {
        return new self(self::ASSESSMENT_RESULT_HAS_SHOWN);
    }

    public static function canNotChangeStatusToWelcome(): self
    {
        return new self(self::CAN_NOT_CHANGE_STATUS_TO_WELCOME);
    }

    public static function userMustFinishCurrentStep(): self
    {
        return new self(self::USER_MUST_FINISH_CURRENT_STEP);
    }
}
