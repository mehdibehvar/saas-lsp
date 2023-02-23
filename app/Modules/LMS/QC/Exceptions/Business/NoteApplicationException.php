<?php

namespace App\Modules\LMS\QC\Exceptions\Business;



use App\Core\General\Contracts\Exceptions\BusinessException;

class NoteApplicationException extends BusinessException
{
    private const NOTE_DOES_NOT_BELONG_TO_USER = 'یادداشت به کاربر تعلق ندارد';

    public static function noteDoesNotBelongToUser(): self
    {
        return new self(self::NOTE_DOES_NOT_BELONG_TO_USER);
    }
}
