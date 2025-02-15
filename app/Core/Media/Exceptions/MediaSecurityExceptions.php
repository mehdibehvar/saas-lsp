<?php

namespace App\Core\Media\Exceptions;

use App\Exceptions\HttpStatusCodeEnum;
use App\Exceptions\TechnicalException;

class MediaSecurityExceptions extends TechnicalException
{
    protected function statusCode(): HttpStatusCodeEnum
    {
        return HttpStatusCodeEnum::HTTP_BAD_REQUEST;
    }

    public static function fileIsNotSafe(string $code): static
    {
        return new static('امنیت فایل آپلود شده مورد تایید نمیباشد. لطفا آن را بررسی  نمایید و یا با پشتیبانی تماس بگیرید (Code: '.$code.')');
    }

    public static function fileHasDoubleExtension(): static
    {
        return new static('لطفا در نام فایل ارسال شده تنها برای پسوند فایل از نقطه استفاده نمایید.');
    }
}
