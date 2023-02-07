<?php

namespace Modules\LMS\Exceptions\Business;

class NoteApplicationException extends \Exception
{
    private const NOTE_DOES_NOT_BELONG_TO_USER = 'یادداشت به کاربر تعلق ندارد';

    public static function noteDoesNotBelongToUser(): self
    {
        return new self(self::NOTE_DOES_NOT_BELONG_TO_USER);
    }
}
