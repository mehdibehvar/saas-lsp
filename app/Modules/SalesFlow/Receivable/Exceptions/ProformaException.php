<?php

namespace App\Modules\SalesFlow\Receivable\Exceptions;

use App\Core\General\Contracts\Exceptions\BusinessException;

class ProformaException extends BusinessException
{
    private const TOTAL_INSTALLMENTS_MISMATCH = 'مجموع مبلغ اقساط با قیمت نهایی سبد مطابقت ندارد';
    private const DEFAULT_GATEWAY_NOT_FOUND = 'درگاه پرداختی برای ایجاد اقساط یافت نشد، لطفا از بخش درگاه ها یک درگاه پیش فرض اضافه کنید';

    private const SELECTED_ENTITY_NOT_FOUND = 'محصول انتخاب شده یافت نشد';

    public static function totalInstallmentsMismatch(): self
    {
        return new self(self::TOTAL_INSTALLMENTS_MISMATCH);
    }

    public static function defaultGatewayNotFound(): self
    {
        return new self(self::DEFAULT_GATEWAY_NOT_FOUND);
    }

    public static function selectedEntityNotFound(): self
    {
        return new self(self::SELECTED_ENTITY_NOT_FOUND);
    }
}
