<?php

namespace Core\Mentor\Exceptions;

use Core\Contracts\BusinessException;

class MentorshipException extends BusinessException
{
    private const USER_IS_NOT_A_MENTOR = 'کاربر نقش منتور را ندارد';

    private const USER_IS_ALREADY_MENTORING_PRODUCT = 'کاربر از قبل منتور این دوره میباشد';

    public static function userIsNotAMentor(): MentorshipException
    {
        return new static(self::USER_IS_NOT_A_MENTOR);
    }

    public static function userIsAlreadyMentoringProduct(): MentorshipException
    {
        return new static(self::USER_IS_ALREADY_MENTORING_PRODUCT);
    }
}
