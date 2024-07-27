<?php

namespace App\Core\Media\Exceptions;

use App\Core\General\Contracts\Exceptions\TechnicalException;
use Symfony\Component\HttpFoundation\Response;

class MediaSecurityExceptions extends TechnicalException
{

    public static function fileIsNotSafe(string $code): static
    {
        return new static('امنیت فایل آپلود شده مورد تایید نمیباشد. لطفا آن را بررسی  نمایید و یا با پشتیبانی تماس بگیرید (Code: '.$code.')', Response::HTTP_BAD_REQUEST);
    }

}
