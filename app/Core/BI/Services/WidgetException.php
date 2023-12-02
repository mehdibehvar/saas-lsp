<?php

namespace App\Core\BI\Services;

use App\Core\General\Contracts\Exceptions\BusinessException;

class WidgetException extends BusinessException
{
    public static function classDoesNotExist(string $className): self
    {
        return new self("کلاس $className ویجت وجود ندارد");
    }

    public static function widgetDoesntImplementationAbstract(string $className): self
    {
        return new self("ویجت کلاس $className را پیاده سازی نکرده است");
    }

    public static function widgetDoesntImplementationMethod(string $methodName): self
    {
        return new self("کلاس ویجت متد $methodName را پیاده سازی نکرده است");
    }

    public static function widgetReturnTypeDoesntImplementationAbstract(string $className): self
    {
        return new self("ابجکت بازگشتی متد از نوع $className نیست");
    }
}