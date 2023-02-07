<?php

namespace Modules\LMS\Exceptions\Business;

class EnrollmentApplicationException extends \Exception
{
    private const USER_DOES_NOT_HAVE_ACCESS_TO_PRODUCT = 'شما دسترسی به این محصول را ندارید';

    public static function userDoesNotHaveAccessToProduct(): self
    {
        return new self(self::USER_DOES_NOT_HAVE_ACCESS_TO_PRODUCT);
    }
}
