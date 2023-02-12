<?php

namespace App\Modules\LMS\Enrollment\Exceptions\Business;



use App\Core\General\Contracts\Exceptions\BusinessException;

class EnrollmentApplicationException extends BusinessException
{
    private const USER_DOES_NOT_HAVE_ACCESS_TO_PRODUCT = 'شما دسترسی به این محصول را ندارید';
    private const ALREADY_ENROLLED = 'قبلا ثبت نام کرده اید';
    private const PRODUCT_IS_NOT_FREE = 'این محصول رایگان نیست';

    public static function userDoesNotHaveAccessToProduct(): self
    {
        return new self(self::USER_DOES_NOT_HAVE_ACCESS_TO_PRODUCT);
    }

    public static function alreadyEnrolled(): self
    {
        return new self(self::ALREADY_ENROLLED);
    }

    public static function productIsNotFree(): self
    {
        return new self(self::PRODUCT_IS_NOT_FREE);
    }
}
