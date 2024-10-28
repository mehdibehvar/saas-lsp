<?php

namespace App\Core\BPMS\Exceptions;

use App\Core\General\Contracts\Exceptions\TechnicalException;

class WorkflowAssignmentException extends TechnicalException
{
    public static function assignmentFailed(): self
    {
        return new self('مشکلی در هنگام ذخیره سازی پیگیری کننده های اختصاصی رخ داده است، لطفا دوباره تلاش کنید');
    }
}
