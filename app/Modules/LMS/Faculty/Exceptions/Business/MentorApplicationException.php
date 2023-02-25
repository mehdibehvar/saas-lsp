<?php

namespace App\Modules\LMS\Faculty\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class MentorApplicationException extends BusinessException
{
    private const USER_IS_NOT_A_MENTOR = 'کاربر نقش منتور را ندارد';

    private const USER_IS_ALREADY_MENTORING_PRODUCT = 'کاربر از قبل منتور این دوره میباشد';

    public static function userIsNotAMentor(): self
    {
        return new static(self::USER_IS_NOT_A_MENTOR);
    }

    public static function userIsAlreadyMentoringProduct(): self
    {
        return new static(self::USER_IS_ALREADY_MENTORING_PRODUCT);
    }
}
