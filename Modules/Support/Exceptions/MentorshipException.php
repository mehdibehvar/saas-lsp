<?php

namespace Modeles\Support\Exceptions;

// TODO: Find class App\Core\Exception\BusinessRuleException; => replace Exception
use Exception;

class MentorshipException extends Exception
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
