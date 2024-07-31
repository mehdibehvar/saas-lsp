<?php

namespace App\Modules\SalesFlow\Payment\Enums;

enum PaymentErrorCode: int
{
    case PAY_FAILED = 0;
    case VERIFY_FAILED = 1;
    case HASH_FAILED = 2;
    case PRICE_FAILED = 3;
    case TECHNICAL_FAILED = 4;
    case DELETED_CART = 5;

    public function toPersian()
    {
        return match ($this) {
            self::PAY_FAILED => 'خطا هنگام ارسال به درگاه',
            self::VERIFY_FAILED => 'خطا هنگام وریفای کردن',
            self::HASH_FAILED => 'خطا در اعتبار سنجی هش',
            self::PRICE_FAILED => 'خطا در مبلغ پرداختی و مبلغ سبد خرید',
            self::TECHNICAL_FAILED => 'خطا در پیاده سازی',
            self::DELETED_CART => 'سبد پرداخت حذف شده',
        };
    }
}
