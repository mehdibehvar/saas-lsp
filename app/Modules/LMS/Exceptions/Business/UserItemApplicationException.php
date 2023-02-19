<?php

namespace App\Modules\LMS\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class UserItemApplicationException extends BusinessException
{
    private const IT_IS_NOT_VISITED = 'برای پخش جلسه باید وارد صفحه جلسه شوید';
    private const IT_IS_NOT_STARTED = 'قبل از تکمیل جلسه باید آن را مشاهده نمایید';

    public static function itIsNotVisited(): self
    {
        return new self(self::IT_IS_NOT_VISITED);
    }

    public static function itIsNotStarted(): self
    {
        return new self(self::IT_IS_NOT_STARTED);
    }
}
