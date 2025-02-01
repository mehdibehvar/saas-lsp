<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\SalesFlow\Payment\Enums;

enum PaymentErrorCode: int
{
    case PAY_FAILED          = 0;
    case VERIFY_FAILED       = 1;
    case HASH_FAILED         = 2;
    case PRICE_FAILED        = 3;
    case TECHNICAL_FAILED    = 4;
    case DELETED_CART        = 5;
    case EXPIRED_CART        = 6;
    case SNAPPAY_INSTALLMENT = 7;
    case DISAPPROVED_CART    = 8;
    case CANCELED_CART    = 9;

    public function toPersian()
    {
        return match ($this) {
            self::PAY_FAILED          => 'پرداخت شما با خطایی مواجه شد، لطفا دوباره تلاش کنید.',
            self::VERIFY_FAILED       => 'ورود اطلاعات پرداخت شما با خطایی مواجه شد، لطفا دوباره تلاش کنید.',
            self::HASH_FAILED         => 'خطایی در اعتبار سنجی پرداخت شما رخ داده است، لطفا دوباره تلاش کنید.',
            self::PRICE_FAILED        => 'مبلغ پرداختی شما با مبلغ سبد خرید شما مطابقت ندارد، لطفا دوباره تلاش کنید.',
            self::TECHNICAL_FAILED    => 'خطایی فنی در سیستم رخ داده است، لطفا دوباره تلاش کنید.',
            self::DELETED_CART        => 'سبد پرداخت شما حذف شده است، لطفا دوباره سبد خرید خود را تشکیل دهید.',
            self::EXPIRED_CART        => 'سبد پرداخت شما منقضی شده است، لطفا دوباره سبد خرید خود را تشکیل دهید.',
            self::SNAPPAY_INSTALLMENT => 'پرداخت شما با درگاه اسنپ پی به صورت قسطی انجام شده است، لطفا برای اطلاعات بیشتر به صفحه پرداخت خود مراجعه کنید.',
            self::DISAPPROVED_CART    => 'پیش فاکتور پرداخت شما هنوز تایید نشده است، بعد از تایید به شما اطلاع خواهیم داد.',
        };
    }
}
